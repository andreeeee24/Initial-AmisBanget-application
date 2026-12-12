<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();
        $categories = [
            'channa' => ['Channa', 'Snakehead eksotis dengan karakter dan corak khas.'],
            'cichlid' => ['Cichlid & Lainnya', 'Predator air tawar dengan warna memikat.'],
        ];

        foreach ($categories as $slug => [$name, $description]) {
            DB::table('categories')->insertOrIgnore([
                'slug' => $slug,
                'name' => $name,
                'description' => $description,
                'updated_at' => $now,
                'created_at' => $now,
            ]);
        }

        $categoryIds = DB::table('categories')->whereIn('slug', array_keys($categories))->pluck('id', 'slug');
        $products = [
            ['channa', 'Giant Snakehead', 350000, 12, 'Ikan kecil, udang', 'high', 'Snakehead berukuran besar dengan tubuh kokoh dan karakter predator yang kuat.', 'giant-snakehead'],
            ['cichlid', 'African Tigerfish', 1250000, 10, 'Ikan kecil, udang', 'high', 'Predator Afrika bertubuh ramping, bergigi tajam, dan aktif berenang.', 'african-tigerfish'],
            ['cichlid', 'Wolf Fish Aimara', 950000, 12, 'Ikan kecil, udang', 'high', 'Aimara dengan rahang kuat dan pola tubuh gelap yang khas.', 'wolf-fish-aimara'],
            ['cichlid', 'Alligator Gar', 250000, 12, 'Ikan kecil, udang', 'high', 'Gar bertubuh memanjang dengan moncong panjang dan sisik keras.', 'alligator-gar'],
            ['cichlid', 'Red-Bellied Piranha', 125000, 8, 'Udang, ikan kecil', 'high', 'Piranha dengan warna kemerahan pada bagian perut dan karakter aktif.', 'red-bellied-piranha'],
            ['cichlid', 'Black Piranha', 350000, 8, 'Udang, ikan kecil', 'high', 'Piranha bertubuh gelap dengan rahang kuat dan tampilan kontras.', 'black-piranha'],
            ['cichlid', 'Freshwater Barracuda', 250000, 10, 'Ikan kecil, udang', 'high', 'Predator air tawar bertubuh ramping dengan moncong runcing.', 'freshwater-barracuda'],
            ['cichlid', 'African Pike', 400000, 10, 'Ikan kecil, udang', 'high', 'Predator Afrika dengan corak tubuh bermotif dan rahang memanjang.', 'african-pike'],
            ['cichlid', 'Helicopter Catfish', 125000, 8, 'Pelet tenggelam, udang', 'medium', 'Lele hias dengan sungut panjang dan bentuk tubuh yang unik.', 'helicopter-catfish'],
            ['cichlid', 'Goliath Tigerfish', 2500000, 10, 'Ikan kecil, udang', 'high', 'Tigerfish Afrika bertubuh kuat dengan gigi panjang yang menonjol.', 'goliath-tigerfish'],
        ];

        foreach ($products as [$category, $name, $price, $size, $food, $aggressiveness, $description, $slug]) {
            DB::table('products')->updateOrInsert(
                ['slug' => $slug],
                [
                    'category_id' => $categoryIds[$category],
                    'name' => $name,
                    'description' => $description,
                    'price' => $price,
                    'stock' => 5,
                    'size_cm' => $size,
                    'food' => $food,
                    'aggressiveness' => $aggressiveness,
                    'doa_policy' => 'Garansi DOA berlaku maksimal 2 jam setelah paket diterima. Sertakan video unboxing tanpa jeda sebagai bukti.',
                    'image' => 'images/products/'.$slug.'.webp',
                    'is_featured' => false,
                    'updated_at' => $now,
                    'created_at' => $now,
                ],
            );
        }
    }

    public function down(): void
    {
        DB::table('products')->whereIn('slug', [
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
        ])->delete();
    }
};
