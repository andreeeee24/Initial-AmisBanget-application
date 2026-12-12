<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@predatorfish.com'], [
            'name' => 'Admin AmisBanget', 'role' => 'admin', 'password' => Hash::make('password'),
        ]);
        User::updateOrCreate(['email' => 'customer@predatorfish.com'], [
            'name' => 'Pelanggan Demo', 'role' => 'customer', 'password' => Hash::make('password'),
        ]);

        $channa = Category::firstOrCreate(['slug' => 'channa'], ['name' => 'Channa', 'description' => 'Snakehead eksotis dengan karakter dan corak khas.']);
        $arowana = Category::firstOrCreate(['slug' => 'arowana'], ['name' => 'Arowana', 'description' => 'Ikan naga yang anggun untuk koleksi istimewa.']);
        $cichlid = Category::firstOrCreate(['slug' => 'cichlid'], ['name' => 'Cichlid & Lainnya', 'description' => 'Predator air tawar dengan warna memikat.']);
        $ray = Category::firstOrCreate(['slug' => 'ikan-pari'], ['name' => 'Ikan Pari', 'description' => 'Ikan pari hias dengan pola dan karakter yang unik.']);
        Category::firstOrCreate(['slug' => 'pakan-perlengkapan'], ['name' => 'Pakan & Perlengkapan', 'description' => 'Kebutuhan untuk merawat ikan kesayangan.']);

        $products = [
            [$ray, 'Black Diamond Stingray', 15000000, 8, 12, 'Udang, kerang, cacing', 'medium', true, 'Pari air tawar bermotif bintik putih kontras pada tubuh hitam yang elegan.', 'images/products/black-diamond-stingray.webp'],
            [$cichlid, 'Peacock Bass Blue Azul', 1250000, 6, 9, 'Ikan kecil, udang', 'high', true, 'Peacock bass dengan kilau biru yang khas dan karakter predator aktif.', 'images/products/peacock-bass-blue-azul.webp'],
            [$arowana, 'Super Red Arowana', 20000000, 3, 18, 'Pelet premium, udang', 'medium', true, 'Arowana merah pilihan dengan postur proporsional dan warna intens.', 'images/products/super-red-arowana.webp'],
            [$cichlid, 'Peacock Bass Monoculus', 1200000, 5, 14, 'Ikan kecil, udang', 'high', false, 'Peacock bass aktif dengan motif mata khas pada bagian ekor.', 'images/products/peacock-bass-monoculus.webp'],
            [$cichlid, 'Payara Armatus', 12000000, 12, 8, 'Ikan kecil, udang', 'high', false, 'Predator sungai bertaring khas dengan tubuh ramping dan gerakan lincah.', 'images/products/payara-armatus.webp'],
            [$cichlid, 'Peacock Bass Fogo', 10000000, 4, 10, 'Ikan kecil, udang', 'high', false, 'Peacock bass dengan warna merah keemasan menyala dan pola gelap yang tegas.', 'images/products/peacock-bass-fogo.webp'],
            [$channa, 'Giant Snakehead', 2000000, 5, 12, 'Ikan kecil, udang', 'high', false, 'Snakehead berukuran besar dengan tubuh kokoh dan karakter predator yang kuat.', 'images/products/giant-snakehead.webp'],
            [$cichlid, 'African Tigerfish', 15000000, 5, 10, 'Ikan kecil, udang', 'high', false, 'Predator Afrika bertubuh ramping, bergigi tajam, dan aktif berenang.', 'images/products/african-tigerfish.webp'],
            [$cichlid, 'Wolf Fish Aimara', 2500000, 5, 12, 'Ikan kecil, udang', 'high', false, 'Aimara dengan rahang kuat dan pola tubuh gelap yang khas.', 'images/products/wolf-fish-aimara.webp'],
            [$cichlid, 'Alligator Gar', 1500000, 5, 12, 'Ikan kecil, udang', 'high', false, 'Gar bertubuh memanjang dengan moncong panjang dan sisik keras.', 'images/products/alligator-gar.webp'],
            [$cichlid, 'Red-Bellied Piranha', 10000000, 5, 8, 'Udang, ikan kecil', 'high', false, 'Piranha dengan warna kemerahan pada bagian perut dan karakter aktif.', 'images/products/red-bellied-piranha.webp'],
            [$cichlid, 'Black Piranha', 12000000, 5, 8, 'Udang, ikan kecil', 'high', false, 'Piranha bertubuh gelap dengan rahang kuat dan tampilan kontras.', 'images/products/black-piranha.webp'],
            [$cichlid, 'Freshwater Barracuda', 1200000, 5, 10, 'Ikan kecil, udang', 'high', false, 'Predator air tawar bertubuh ramping dengan moncong runcing.', 'images/products/freshwater-barracuda.webp'],
            [$cichlid, 'African Pike', 10000000, 5, 10, 'Ikan kecil, udang', 'high', false, 'Predator Afrika dengan corak tubuh bermotif dan rahang memanjang.', 'images/products/african-pike.webp'],
            [$cichlid, 'Helicopter Catfish', 1000000, 5, 8, 'Pelet tenggelam, udang', 'medium', false, 'Lele hias dengan sungut panjang dan bentuk tubuh yang unik.', 'images/products/helicopter-catfish.webp'],
            [$cichlid, 'Goliath Tigerfish', 20000000, 5, 10, 'Ikan kecil, udang', 'high', false, 'Tigerfish Afrika bertubuh kuat dengan gigi panjang yang menonjol.', 'images/products/goliath-tigerfish.webp'],
        ];

        foreach ($products as [$category, $name, $price, $stock, $size, $food, $aggression, $featured, $description, $image]) {
            Product::updateOrCreate(['slug' => Str::slug($name)], [
                'category_id' => $category->id, 'name' => $name, 'description' => $description,
                'price' => $price, 'stock' => $stock, 'size_cm' => $size, 'food' => $food,
                'aggressiveness' => $aggression, 'doa_policy' => 'Garansi DOA berlaku maksimal 2 jam setelah paket diterima. Sertakan video unboxing tanpa jeda sebagai bukti.',
                'is_featured' => $featured, 'image' => $image,
            ]);
        }
    }
}
