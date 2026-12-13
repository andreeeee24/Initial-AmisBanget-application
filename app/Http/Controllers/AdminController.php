<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $stats = DB::query()->selectRaw(
            'COALESCE((SELECT SUM(total) FROM orders WHERE payment_status = ? AND status = ?), 0) as revenue,
            (SELECT COUNT(*) FROM orders WHERE payment_status = ?) as new_orders,
            COALESCE((SELECT SUM(stock) FROM products), 0) as stock,
            (SELECT COUNT(*) FROM products) as products_count',
            ['berhasil', 'terkirim', 'menunggu_pembayaran']
        )->first();

        return view('admin.dashboard', [
            'revenue' => $stats->revenue,
            'newOrders' => $stats->new_orders,
            'stock' => $stats->stock,
            'productsCount' => $stats->products_count,
            'latestOrders' => Order::with(['user', 'items'])->latest()->take(6)->get(),
        ]);
    }

    public function products(): View
    {
        return view('admin.products.index', ['products' => Product::with('category')->latest()->paginate(12)]);
    }

    public function createProduct(): View
    {
        return view('admin.products.form', ['product' => new Product, 'categories' => Category::orderBy('name')->get()]);
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        $data = $this->validateProduct($request);
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['image'] = $data['image']?->store('products', 'public');
        Product::create($data);

        return redirect()->route('admin.products')->with('success', 'Produk baru berhasil ditambahkan.');
    }

    public function editProduct(Product $product): View
    {
        return view('admin.products.form', ['product' => $product, 'categories' => Category::orderBy('name')->get()]);
    }

    public function updateProduct(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validateProduct($request);
        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $data['image']->store('products', 'public');
        } else {
            unset($data['image']);
        }
        $data['slug'] = $this->uniqueSlug($data['name'], $product->id);
        $product->update($data);

        return redirect()->route('admin.products')->with('success', 'Data produk berhasil diperbarui.');
    }

    public function deleteProduct(Product $product): RedirectResponse
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();

        return back()->with('success', 'Produk berhasil dihapus.');
    }

    public function categories(): View
    {
        return view('admin.categories.index', ['categories' => Category::withCount('products')->orderBy('name')->get()]);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);
        Category::create($data + ['slug' => Str::slug($data['name'])]);

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function updateCategory(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories')->ignore($category->id)],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);
        $category->update($data + ['slug' => Str::slug($data['name'])]);

        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function deleteCategory(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return back()->with('error', 'Kategori masih memiliki produk. Pindahkan atau hapus produk terlebih dahulu.');
        }
        $category->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }

    public function orders(): View
    {
        return view('admin.orders.index', ['orders' => Order::with(['user', 'items'])->latest()->paginate(15)]);
    }

    public function users(): View
    {
        return view('admin.users.index', [
            'users' => User::query()->orderBy('role')->orderBy('name')->paginate(20),
            'roleCounts' => User::query()->selectRaw('role, COUNT(*) as total')->groupBy('role')->pluck('total', 'role'),
        ]);
    }

    public function updateOrder(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'payment_status' => ['sometimes', 'required', Rule::in(['menunggu_pembayaran', 'berhasil', 'ditolak'])],
            'status' => ['sometimes', 'required', Rule::in(['menunggu_pengiriman', 'terkirim', 'dibatalkan'])],
        ]);
        if ($data === []) {
            throw ValidationException::withMessages(['status' => 'Pilih status pembayaran atau status pengiriman.']);
        }

        DB::transaction(function () use ($order, $data) {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);
            if (($data['payment_status'] ?? null) === 'berhasil' && ! $lockedOrder->payment_proof) {
                throw ValidationException::withMessages([
                    'payment_status' => 'Belum ada bukti transfer untuk diverifikasi.',
                ]);
            }

            if (isset($data['status']) && ! in_array($data['status'], $lockedOrder->adminStatusOptions($data['payment_status'] ?? null), true)) {
                throw ValidationException::withMessages([
                    'status' => 'Status pesanan harus mengikuti alur pembayaran dan pengiriman.',
                ]);
            }

            $willBeCancelled = ($data['status'] ?? $lockedOrder->status) === 'dibatalkan';

            if ($lockedOrder->status !== 'dibatalkan' && $willBeCancelled) {
                foreach ($lockedOrder->items as $item) {
                    if ($item->product_id) {
                        Product::whereKey($item->product_id)->lockForUpdate()->increment('stock', $item->quantity);
                    }
                }
            }

            $lockedOrder->update($data);
        });

        return back()->with('success', 'Status pembayaran atau pengiriman berhasil diperbarui.');
    }

    public function settings(): View
    {
        return view('admin.settings', ['setting' => StoreSetting::current()]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'bank_name' => ['required', 'string', 'max:100'],
            'account_number' => ['required', 'string', 'max:50'],
            'account_holder' => ['required', 'string', 'max:120'],
        ]);

        StoreSetting::current()->update($data);

        return back()->with('success', 'Informasi rekening pembayaran berhasil diperbarui.');
    }

    private function validateProduct(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['required', 'string', 'min:10', 'max:5000'],
            'price' => ['required', 'integer', 'min:1000'],
            'stock' => ['required', 'integer', 'min:0'],
            'size_cm' => ['nullable', 'numeric', 'min:0', 'max:999'],
            'food' => ['nullable', 'string', 'max:150'],
            'aggressiveness' => ['required', Rule::in(['low', 'medium', 'high'])],
            'doa_policy' => ['nullable', 'string', 'max:1500'],
            'image' => ['nullable', 'image', 'max:4096'],
            'is_featured' => ['nullable', 'boolean'],
        ]);
        $data['is_featured'] = $request->boolean('is_featured');

        return $data;
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $counter = 1;
        while (Product::where('slug', $slug)->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
