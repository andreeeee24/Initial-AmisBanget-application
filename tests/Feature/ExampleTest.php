<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\StoreSetting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_root_shows_login_and_catalog_requires_authentication(): void
    {
        $this->get('/')->assertOk()->assertSee('Masuk ke akunmu');
        $this->get('/shop')->assertRedirect(route('login'));
    }

    public function test_asset_urls_respect_the_forwarded_https_scheme(): void
    {
        $this->withServerVariables([
            'REMOTE_ADDR' => '127.0.0.1',
            'HTTP_X_FORWARDED_PROTO' => 'https',
        ])->get('/')
            ->assertOk()
            ->assertSee('https://localhost/images/fish-skeleton.jpeg');
    }

    public function test_expired_login_session_redirects_to_a_fresh_login_form(): void
    {
        $this->app->detectEnvironment(fn () => 'production');

        $this->post('/login', [
            'email' => 'admin@predatorfish.com',
            'password' => 'password',
        ])->assertRedirect(route('login', ['session' => 'expired']));

        $this->get(route('login', ['session' => 'expired']))
            ->assertOk()
            ->assertSee('Sesi formulir telah kedaluwarsa. Silakan masuk kembali.');
    }

    public function test_expired_logout_session_redirects_to_a_fresh_login_form(): void
    {
        $this->actingAs(User::factory()->create());
        $this->app->detectEnvironment(fn () => 'production');

        $this->post('/logout')
            ->assertRedirect(route('login', ['session' => 'expired']));
    }

    public function test_seeded_admin_can_log_in_and_is_limited_to_admin_routes(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@predatorfish.com')->firstOrFail();

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($admin);
        $this->get('/dashboard')->assertRedirect(route('admin.dashboard'));
        $this->get('/admin')
            ->assertOk()
            ->assertSee('data-menu-toggle', false)
            ->assertSee(route('admin.products'))
            ->assertDontSee(route('shop.index'));
        $this->get('/shop')->assertForbidden();
    }

    public function test_admin_dashboard_aggregates_revenue_orders_and_product_stats(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create();
        $category = Category::create(['name' => 'Dashboard Metrics', 'slug' => 'dashboard-metrics']);
        $existingRevenue = Order::where('payment_status', 'berhasil')->where('status', 'terkirim')->sum('total');
        $existingNewOrders = Order::where('payment_status', 'menunggu_pembayaran')->count();
        $existingStock = Product::sum('stock');
        $existingProductCount = Product::count();
        Product::create([
            'category_id' => $category->id,
            'name' => 'Dashboard Metrics Fish',
            'slug' => 'dashboard-metrics-fish',
            'description' => 'Produk untuk menguji ringkasan dashboard.',
            'price' => 150000,
            'stock' => 7,
            'aggressiveness' => 'medium',
        ]);
        Order::create([
            'order_number' => 'PF-DASH-PAID',
            'user_id' => $customer->id,
            'total' => 250000,
            'status' => 'terkirim',
            'payment_status' => 'berhasil',
            'shipping_address' => 'Jalan Ikan Nomor 10, Kota Bandung',
            'phone' => '08123456789',
            'courier' => 'Ojek Online Instan',
        ]);
        Order::create([
            'order_number' => 'PF-DASH-PENDING',
            'user_id' => $customer->id,
            'total' => 90000,
            'status' => 'menunggu_pengiriman',
            'payment_status' => 'menunggu_pembayaran',
            'shipping_address' => 'Jalan Ikan Nomor 10, Kota Bandung',
            'phone' => '08123456789',
            'courier' => 'Ojek Online Instan',
        ]);

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertViewHas('revenue', fn ($value) => (int) $value === $existingRevenue + 250000)
            ->assertViewHas('newOrders', fn ($value) => (int) $value === $existingNewOrders + 1)
            ->assertViewHas('stock', fn ($value) => (int) $value === $existingStock + 7)
            ->assertViewHas('productsCount', fn ($value) => (int) $value === $existingProductCount + 1);
    }

    public function test_seeded_customer_can_log_in_and_is_limited_to_customer_routes(): void
    {
        $this->seed(DatabaseSeeder::class);

        $customer = User::where('email', 'customer@predatorfish.com')->firstOrFail();

        $this->post('/login', [
            'email' => $customer->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($customer);
        $this->get('/dashboard')->assertRedirect(route('shop.index'));
        $this->get('/shop')
            ->assertOk()
            ->assertSee('data-menu-toggle', false)
            ->assertSee(route('shop.index'))
            ->assertSee(route('cart.index'))
            ->assertDontSee(route('admin.dashboard'));
        $this->get('/admin')->assertForbidden();
    }

    public function test_admin_cannot_access_customer_catalog(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get('/shop')->assertForbidden();
    }

    public function test_cancelling_an_order_restores_stock_only_once(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create();
        $category = Category::firstOrCreate(['slug' => 'channa'], ['name' => 'Channa']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Channa Demo',
            'slug' => 'channa-demo',
            'description' => 'Ikan demo untuk pengujian.',
            'price' => 100000,
            'stock' => 3,
            'aggressiveness' => 'medium',
        ]);
        $order = Order::create([
            'order_number' => 'PF-TEST-001',
            'user_id' => $customer->id,
            'total' => 200000,
            'status' => 'menunggu_pengiriman',
            'payment_status' => 'berhasil',
            'shipping_address' => 'Jalan Ikan Nomor 10, Kota Bandung',
            'phone' => '08123456789',
            'courier' => 'Ojek Online Instan',
        ]);
        $order->items()->create(['product_id' => $product->id, 'product_name' => $product->name, 'quantity' => 2, 'price' => 100000]);

        $this->actingAs($admin)->patch(route('admin.orders.update', $order), ['status' => 'dibatalkan'])->assertRedirect();
        $this->patch(route('admin.orders.update', $order), ['status' => 'dibatalkan'])->assertRedirect();

        $this->assertSame(5, $product->fresh()->stock);
    }

    public function test_admin_order_status_changes_follow_the_shipping_flow_and_show_product_names(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create();
        $category = Category::create(['name' => 'Feature Test Cichlid', 'slug' => 'feature-test-cichlid']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Peacock Bass Blue Azul',
            'slug' => 'peacock-bass-blue-azul',
            'description' => 'Peacock bass pilihan untuk pengujian.',
            'price' => 250000,
            'stock' => 4,
            'aggressiveness' => 'high',
        ]);
        $order = Order::create([
            'order_number' => 'PF-TEST-002',
            'user_id' => $customer->id,
            'total' => 250000,
            'status' => 'menunggu_pengiriman',
            'payment_proof' => 'payment-proofs/bukti-demo.jpg',
            'shipping_address' => 'Jalan Ikan Nomor 10, Kota Bandung',
            'phone' => '08123456789',
            'courier' => 'Ojek Online Instan',
        ]);
        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'quantity' => 1,
            'price' => $product->price,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.orders'))
            ->assertOk()
            ->assertSee('No. PF-TEST-002')
            ->assertSee('Peacock Bass Blue Azul')
            ->assertSee('Status pengiriman')
            ->assertSee('Menunggu pengiriman')
            ->assertSee('value="terkirim"', false)
            ->assertSee('disabled>Terkirim', false)
            ->assertDontSee('Hubungi kami');

        $this->patch(route('admin.orders.update', $order), ['status' => 'terkirim'])
            ->assertRedirect()
            ->assertSessionHasErrors('status');
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'menunggu_pengiriman']);

        $this->patch(route('admin.orders.update', $order), ['status' => 'terkirim'])
            ->assertRedirect()
            ->assertSessionHasErrors('status');
        $this->patch(route('admin.orders.update', $order), [
            'payment_status' => 'berhasil',
            'status' => 'terkirim',
        ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Status pembayaran atau pengiriman berhasil diperbarui.');
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'terkirim', 'payment_status' => 'berhasil']);

        $orderWithoutProof = Order::create([
            'order_number' => 'PF-TEST-003',
            'user_id' => $customer->id,
            'total' => 100000,
            'status' => 'menunggu_pengiriman',
            'shipping_address' => 'Jalan Ikan Nomor 10, Kota Bandung',
            'phone' => '08123456789',
            'courier' => 'Ojek Online Instan',
        ]);
        $this->patch(route('admin.orders.update', $orderWithoutProof), ['payment_status' => 'berhasil'])
            ->assertRedirect()
            ->assertSessionHasErrors('payment_status');
        $this->assertDatabaseHas('orders', ['id' => $orderWithoutProof->id, 'payment_status' => 'menunggu_pembayaran']);
    }

    public function test_admin_can_monitor_registered_users_and_customer_cart_has_plus_minus_controls(): void
    {
        $admin = User::factory()->create(['name' => 'Admin Tunggal', 'role' => 'admin']);
        $customer = User::factory()->create([
            'name' => 'Pelanggan Terdaftar',
            'email' => 'terdaftar@example.test',
            'role' => 'customer',
        ]);
        $this->actingAs($admin)
            ->get(route('admin.users'))
            ->assertOk()
            ->assertSee('Role Admin')
            ->assertSee('Role Customer')
            ->assertSee('Admin Tunggal')
            ->assertSee('terdaftar@example.test');

        $category = Category::firstOrCreate(['slug' => 'quantity-test'], ['name' => 'Quantity Test']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Ikan Jumlah',
            'slug' => 'ikan-jumlah',
            'description' => 'Produk untuk menguji kontrol jumlah keranjang.',
            'price' => 1500000,
            'stock' => 4,
            'aggressiveness' => 'medium',
        ]);
        $cart = $customer->cartItems()->create(['product_id' => $product->id, 'quantity' => 2]);

        $this->actingAs($customer)
            ->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Tambah jumlah Ikan Jumlah')
            ->assertSee('Kurangi jumlah Ikan Jumlah')
            ->assertDontSee('↻');

        $this->patch(route('cart.update', $cart), ['quantity' => 3])
            ->assertRedirect()
            ->assertSessionHas('success', 'Jumlah keranjang diperbarui.');
        $this->assertDatabaseHas('carts', ['id' => $cart->id, 'quantity' => 3]);
        $this->patch(route('cart.update', $cart), ['quantity' => 2])->assertRedirect();
        $this->assertDatabaseHas('carts', ['id' => $cart->id, 'quantity' => 2]);
    }

    public function test_customer_can_update_profile_and_checkout_with_admin_payment_details(): void
    {
        Storage::fake('private');
        $customer = User::factory()->create([
            'name' => 'Nama Lama',
            'email' => 'lama@example.test',
            'role' => 'customer',
        ]);
        $this->actingAs($customer)->patch(route('profile.update'), [
            'name' => 'Nama Lengkap',
            'nickname' => 'Panggilan',
            'alamat' => 'Jalan Sungai Amazon Nomor 12, Kota Bogor',
            'email' => 'baru@example.test',
            'no_hp' => '081234567890',
        ])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseHas('users', [
            'id' => $customer->id,
            'name' => 'Nama Lengkap',
            'nickname' => 'Panggilan',
            'email' => 'baru@example.test',
            'no_hp' => '081234567890',
        ]);

        StoreSetting::current()->update([
            'bank_name' => 'Bank Contoh',
            'account_number' => '1234567890',
            'account_holder' => 'AmisBanget',
        ]);
        $category = Category::firstOrCreate(['slug' => 'checkout-test'], ['name' => 'Checkout Test']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Ikan Checkout',
            'slug' => 'ikan-checkout',
            'description' => 'Produk untuk pengujian alur checkout.',
            'price' => 1500000,
            'stock' => 3,
            'aggressiveness' => 'medium',
        ]);
        $customer->cartItems()->create(['product_id' => $product->id, 'quantity' => 1]);

        $this->get(route('checkout'))
            ->assertOk()
            ->assertSee('Panggilan')
            ->assertSee('Jalan Sungai Amazon Nomor 12, Kota Bogor');

        $this->post(route('checkout.payment'), [
            'recipient_name' => 'Penerima Pesanan',
            'shipping_address' => 'Alamat tujuan lengkap nomor 55, Kota Bogor',
            'phone' => '081234567890',
            'courier' => 'Ojek Online Instan',
        ])->assertRedirect(route('checkout.payment.show'));

        $this->get(route('checkout.payment.show'))
            ->assertOk()
            ->assertSee('Bank Contoh')
            ->assertSee('1234567890')
            ->assertSee('AmisBanget');

        $this->post(route('checkout.store'), [
            'payment_proof' => UploadedFile::fake()->image('bukti.jpg'),
        ])->assertRedirect();

        $order = Order::query()->latest('id')->firstOrFail();
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'recipient_name' => 'Penerima Pesanan',
            'payment_status' => 'menunggu_pembayaran',
            'status' => 'menunggu_pengiriman',
            'shipping_address' => 'Alamat tujuan lengkap nomor 55, Kota Bogor',
        ]);
        Storage::disk('private')->assertExists($order->payment_proof);
        Storage::disk('public')->assertMissing($order->payment_proof);
        $this->assertSame(2, $product->fresh()->stock);

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->get(route('admin.settings'))
            ->assertOk()
            ->assertSee('Rekening pembayaran');
        $this->put(route('admin.settings.update'), [
            'bank_name' => 'Bank Contoh',
            'account_number' => '1234567890',
            'account_holder' => 'AmisBanget',
        ])->assertRedirect();
        $this->assertDatabaseHas('store_settings', [
            'bank_name' => 'Bank Contoh',
            'account_number' => '1234567890',
            'account_holder' => 'AmisBanget',
        ]);
        $this->actingAs($admin)->patch(route('admin.orders.update', $order), [
            'payment_status' => 'berhasil',
            'status' => 'terkirim',
        ])->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => 'berhasil',
            'status' => 'terkirim',
        ]);
        $this->actingAs($customer)
            ->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee('Pengiriman: Terkirim')
            ->assertSee('Pembayaran: Berhasil');
    }

    public function test_customer_cannot_upload_payment_proof_over_four_megabytes(): void
    {
        StoreSetting::current()->update([
            'bank_name' => 'Bank Contoh',
            'account_number' => '1234567890',
            'account_holder' => 'AmisBanget',
        ]);
        $customer = User::factory()->create(['role' => 'customer']);

        $this->actingAs($customer)
            ->withSession(['checkout.shipping' => []])
            ->post(route('checkout.store'), [
                'payment_proof' => UploadedFile::fake()->image('bukti.jpg')->size(4097),
            ])
            ->assertSessionHasErrors('payment_proof');
    }

    public function test_admin_can_upload_product_photo_within_limit_and_oversized_photos_are_rejected(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::create(['name' => 'Kategori Upload', 'slug' => 'kategori-upload']);

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Ikan Uji Upload',
            'category_id' => $category->id,
            'description' => 'Produk untuk menguji penyimpanan foto ikan.',
            'price' => 150000,
            'stock' => 2,
            'aggressiveness' => 'medium',
            'image' => UploadedFile::fake()->image('ikan.jpg'),
        ])->assertRedirect(route('admin.products'));

        $product = Product::where('slug', 'ikan-uji-upload')->firstOrFail();
        Storage::disk('public')->assertExists($product->image);

        $this->post(route('admin.products.store'), [
            'name' => 'Ikan Uji Upload Besar',
            'category_id' => $category->id,
            'description' => 'Produk untuk menguji batas ukuran foto ikan.',
            'price' => 150000,
            'stock' => 2,
            'aggressiveness' => 'medium',
            'image' => UploadedFile::fake()->image('ikan-besar.jpg')->size(4097),
        ])->assertSessionHasErrors('image');
    }

    public function test_authenticated_user_can_change_password_after_verifying_current_password(): void
    {
        $user = User::factory()->create(['password' => 'password']);

        $this->actingAs($user)->patch(route('profile.password.update'), [
            'current_password' => 'password',
            'password' => 'A much stronger password 2026!',
            'password_confirmation' => 'A much stronger password 2026!',
        ])->assertRedirect()
            ->assertSessionHas('success', 'Kata sandi berhasil diperbarui.');

        $this->assertTrue(Hash::check('A much stronger password 2026!', $user->fresh()->password));

        $this->patch(route('profile.password.update'), [
            'current_password' => 'wrong-password',
            'password' => 'Another secure password 2026!',
            'password_confirmation' => 'Another secure password 2026!',
        ])->assertRedirect()
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('A much stronger password 2026!', $user->fresh()->password));
    }

    public function test_demo_catalog_uses_the_requested_fish_names_and_photos(): void
    {
        $this->seed();

        $this->assertDatabaseHas('products', [
            'slug' => 'black-diamond-stingray',
            'image' => 'images/products/black-diamond-stingray.webp',
        ]);
        $this->assertDatabaseHas('products', [
            'slug' => 'peacock-bass-blue-azul',
            'image' => 'images/products/peacock-bass-blue-azul.webp',
        ]);
        $this->assertDatabaseHas('products', [
            'slug' => 'payara-armatus',
            'image' => 'images/products/payara-armatus.webp',
        ]);
        $this->assertDatabaseHas('products', ['slug' => 'peacock-bass-fogo']);

        foreach ([
            'giant-snakehead',
            'african-tigerfish',
            'wolf-fish-aimara',
            'alligator-gar',
            'red-bellied-piranha',
            'black-piranha',
            'freshwater-barracuda',
            'african-pike',
            'helicopter-catfish',
            'goliath-tigerfish',
        ] as $slug) {
            $this->assertDatabaseHas('products', [
                'slug' => $slug,
                'image' => 'images/products/'.$slug.'.webp',
            ]);
        }

        foreach ([
            'peacock-bass-blue-azul' => 1250000,
            'peacock-bass-monoculus' => 1200000,
            'payara-armatus' => 12000000,
            'peacock-bass-fogo' => 10000000,
            'giant-snakehead' => 2000000,
            'wolf-fish-aimara' => 2500000,
            'alligator-gar' => 1500000,
            'red-bellied-piranha' => 10000000,
            'black-piranha' => 12000000,
            'freshwater-barracuda' => 1200000,
            'african-pike' => 10000000,
            'helicopter-catfish' => 1000000,
        ] as $slug => $price) {
            $this->assertDatabaseHas('products', ['slug' => $slug, 'price' => $price]);
        }

        foreach ([
            'black-diamond-stingray' => 15000000,
            'super-red-arowana' => 20000000,
            'african-tigerfish' => 15000000,
            'goliath-tigerfish' => 20000000,
        ] as $slug => $price) {
            $this->assertDatabaseHas('products', ['slug' => $slug, 'price' => $price]);
        }

        $this->assertSame(0, Product::where('price', '<', 1000000)->count());
    }

    public function test_uploaded_product_images_use_the_public_storage_url(): void
    {
        Storage::fake('public');
        config(['filesystems.disks.public.url' => 'https://storage.example.test/amisbanget']);
        Storage::forgetDisk('public');

        $product = new Product(['image' => 'products/ikan.webp']);

        $this->assertSame(
            'https://storage.example.test/amisbanget/products/ikan.webp',
            $product->image_url
        );
    }

    public function test_payment_proofs_are_available_only_to_the_order_owner_and_admin(): void
    {
        Storage::fake('private');
        $owner = User::factory()->create();
        $otherCustomer = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $proofPath = UploadedFile::fake()->image('bukti.jpg')->store('payment-proofs', 'private');
        $order = Order::create([
            'order_number' => 'PF-PRIVATE-001',
            'user_id' => $owner->id,
            'total' => 1000000,
            'status' => 'menunggu_pengiriman',
            'payment_proof' => $proofPath,
            'shipping_address' => 'Jalan Sungai Amazon Nomor 12, Kota Bogor',
            'phone' => '08******',
            'courier' => 'Ojek Online Instan',
        ]);

        $this->actingAs($owner)
            ->get(route('orders.payment-proof', $order))
            ->assertOk();
        $this->actingAs($otherCustomer)
            ->get(route('orders.payment-proof', $order))
            ->assertNotFound();
        $this->actingAs($admin)
            ->get(route('orders.payment-proof', $order))
            ->assertOk();

        $missingProofOrder = Order::create([
            'order_number' => 'PF-PRIVATE-002',
            'user_id' => $owner->id,
            'total' => 1000000,
            'status' => 'menunggu_pengiriman',
            'payment_proof' => 'payment-proofs/missing.jpg',
            'shipping_address' => 'Jalan Sungai Amazon Nomor 12, Kota Bogor',
            'phone' => '08******',
            'courier' => 'Ojek Online Instan',
        ]);
        $this->actingAs($owner)
            ->get(route('orders.payment-proof', $missingProofOrder))
            ->assertNotFound();

        $this->assertSame(route('orders.payment-proof', $order), $order->payment_proof_url);
    }
}
