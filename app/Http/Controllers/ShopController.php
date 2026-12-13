<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\StoreSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ShopController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::with('category')
            ->where('stock', '>', 0)
            ->when($request->filled('q'), fn ($query) => $query->where('name', 'like', '%'.$request->string('q').'%'))
            ->when($request->filled('category'), fn ($query) => $query->where('category_id', $request->integer('category')))
            ->when($request->filled('size'), function ($query) use ($request) {
                match ($request->input('size')) {
                    'small' => $query->where('size_cm', '<', 15),
                    'medium' => $query->whereBetween('size_cm', [15, 25]),
                    'large' => $query->where('size_cm', '>', 25),
                    default => null,
                };
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('shop.index', [
            'products' => $products,
            'categories' => Category::withCount('products')->orderBy('name')->get(),
            'featured' => Product::where('is_featured', true)->where('stock', '>', 0)->latest()->take(3)->get(),
        ]);
    }

    public function show(Product $product): View
    {
        abort_if($product->stock < 1, 404);

        return view('shop.show', ['product' => $product->load('category')]);
    }

    public function addToCart(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:'.$product->stock]]);
        $cart = Cart::firstOrNew(['user_id' => $request->user()->id, 'product_id' => $product->id]);
        $quantity = $cart->exists ? $cart->quantity + $data['quantity'] : $data['quantity'];
        abort_if($quantity > $product->stock, 422, 'Jumlah di keranjang melebihi stok tersedia.');
        $cart->quantity = $quantity;
        $cart->save();

        return redirect()->route('cart.index')->with('success', 'Ikan berhasil ditambahkan ke keranjang.');
    }

    public function cart(Request $request): View
    {
        $items = $request->user()->cartItems()->with('product')->get();

        return view('shop.cart', compact('items'));
    }

    public function updateCart(Request $request, Cart $cart): RedirectResponse
    {
        abort_unless($cart->user_id === $request->user()->id, 404);
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:'.$cart->product->stock]]);
        $cart->update($data);

        return back()->with('success', 'Jumlah keranjang diperbarui.');
    }

    public function removeCart(Request $request, Cart $cart): RedirectResponse
    {
        abort_unless($cart->user_id === $request->user()->id, 404);
        $cart->delete();

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    public function checkout(Request $request): View|RedirectResponse
    {
        $items = $request->user()->cartItems()->with('product')->get();
        if ($items->isEmpty()) {
            return redirect()->route('shop.index')->with('error', 'Keranjang masih kosong.');
        }

        return view('shop.checkout', compact('items'));
    }

    public function startPayment(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'recipient_name' => ['required', 'string', 'max:120'],
            'shipping_address' => ['required', 'string', 'min:12', 'max:1500'],
            'phone' => ['required', 'string', 'max:30'],
            'courier' => ['required', Rule::in(['Ojek Online Instan', 'Kargo Kereta / Travel', 'Ekspedisi Reguler'])],
        ]);

        if ($request->user()->cartItems()->doesntExist()) {
            return redirect()->route('shop.index')->with('error', 'Keranjang masih kosong.');
        }

        $request->session()->put('checkout.shipping', $data);

        return redirect()->route('checkout.payment.show');
    }

    public function payment(Request $request): View|RedirectResponse
    {
        if (! $request->session()->has('checkout.shipping')) {
            return redirect()->route('checkout')->with('error', 'Lengkapi informasi pengiriman terlebih dahulu.');
        }

        $items = $request->user()->cartItems()->with('product')->get();
        if ($items->isEmpty()) {
            $request->session()->forget('checkout.shipping');

            return redirect()->route('shop.index')->with('error', 'Keranjang masih kosong.');
        }

        return view('shop.checkout-payment', [
            'items' => $items,
            'setting' => StoreSetting::current(),
        ]);
    }

    public function placeOrder(Request $request): RedirectResponse
    {
        abort_unless($request->session()->has('checkout.shipping'), 403, 'Sesi checkout berakhir. Silakan isi ulang informasi pengiriman.');
        $setting = StoreSetting::current();
        if (! $setting->bank_name || ! $setting->account_number || ! $setting->account_holder) {
            return redirect()->route('checkout.payment.show')
                ->with('error', 'Admin belum mengatur rekening pembayaran.');
        }

        $data = $request->validate([
            'payment_proof' => ['required', 'image', 'max:4096'],
        ]);
        $shipping = $request->session()->get('checkout.shipping');

        $order = DB::transaction(function () use ($request, $data, $shipping) {
            $cartItems = $request->user()->cartItems()->with('product')->lockForUpdate()->get();
            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages(['payment_proof' => 'Keranjang kosong. Silakan mulai checkout kembali.']);
            }

            foreach ($cartItems as $item) {
                $product = Product::whereKey($item->product_id)->lockForUpdate()->firstOrFail();
                if ($item->quantity > $product->stock) {
                    abort(422, 'Stok '.$product->name.' tidak mencukupi.');
                }
            }

            $order = Order::create([
                'order_number' => 'PF-'.now()->format('ymd').'-'.Str::upper(Str::random(6)),
                'user_id' => $request->user()->id,
                'recipient_name' => $shipping['recipient_name'],
                'total' => $cartItems->sum(fn ($item) => $item->product->price * $item->quantity),
                'status' => 'menunggu_pengiriman',
                'shipping_address' => $shipping['shipping_address'],
                'phone' => $shipping['phone'],
                'courier' => $shipping['courier'],
                'payment_proof' => $data['payment_proof']->store('payment-proofs', 'private'),
            ]);

            foreach ($cartItems as $item) {
                $product = Product::whereKey($item->product_id)->lockForUpdate()->firstOrFail();
                $product->decrement('stock', $item->quantity);
                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $item->quantity,
                    'price' => $product->price,
                ]);
            }
            $request->user()->cartItems()->delete();

            return $order;
        });

        $request->session()->forget('checkout.shipping');

        return redirect()->route('orders.show', $order)->with('success', 'Pesanan berhasil dikirim. Admin akan memeriksa bukti pembayaran Anda.');
    }

    public function orders(Request $request): View
    {
        $orders = $request->user()->orders()->with('items')->latest()->paginate(10);

        return view('shop.orders', compact('orders'));
    }

    public function showOrder(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        return view('shop.order-show', ['order' => $order->load(['items', 'user'])]);
    }

    public function paymentProof(Request $request, Order $order): StreamedResponse
    {
        $disk = Storage::disk('private');
        abort_unless(
            $order->payment_proof
                && ($request->user()->role === 'admin' || $order->user_id === $request->user()->id)
                && $disk->exists($order->payment_proof),
            404
        );

        return $disk->response($order->payment_proof);
    }

}
