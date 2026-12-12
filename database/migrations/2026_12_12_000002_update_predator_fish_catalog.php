<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();
        DB::table('categories')->updateOrInsert(['slug' => 'ikan-pari'], [
            'name' => 'Ikan Pari',
            'description' => 'Ikan pari hias dengan pola dan karakter yang unik.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('categories')->updateOrInsert(['slug' => 'cichlid'], [
            'name' => 'Cichlid & Lainnya',
            'description' => 'Predator air tawar dengan warna memikat.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $rayCategoryId = DB::table('categories')->where('slug', 'ikan-pari')->value('id');
        $cichlidCategoryId = DB::table('categories')->where('slug', 'cichlid')->value('id');

        $renames = [
            'channa-pulchra' => [
                'slug' => 'black-diamond-stingray',
                'name' => 'Black Diamond Stingray',
                'category_id' => $rayCategoryId,
                'description' => 'Pari air tawar bermotif bintik putih kontras pada tubuh hitam yang elegan.',
                'image' => 'images/products/black-diamond-stingray.png',
            ],
            'channa-andrao' => [
                'slug' => 'peacock-bass-blue-azul',
                'name' => 'Peacock Bass Blue Azul',
                'category_id' => $cichlidCategoryId,
                'description' => 'Peacock bass dengan kilau biru yang khas dan karakter predator aktif.',
                'image' => 'images/products/peacock-bass-blue-azul.jpg',
            ],
            'oscar-albino-tiger' => [
                'slug' => 'payara-armatus',
                'name' => 'Payara Armatus',
                'category_id' => $cichlidCategoryId,
                'description' => 'Predator sungai bertaring khas dengan tubuh ramping dan gerakan lincah.',
                'image' => 'images/products/payara-armatus.png',
            ],
            'datz-indo-gold' => [
                'slug' => 'peacock-bass-fogo',
                'name' => 'Peacock Bass Fogo',
                'category_id' => $cichlidCategoryId,
                'description' => 'Peacock bass dengan warna merah keemasan menyala dan pola gelap yang tegas.',
                'image' => 'images/products/peacock-bass-fogo.png',
            ],
        ];

        foreach ($renames as $oldSlug => $attributes) {
            DB::table('products')->where('slug', $oldSlug)->update($attributes + ['updated_at' => $now]);
        }

        DB::table('products')->where('slug', 'peacock-bass-monoculus')->update([
            'image' => 'images/products/peacock-bass-monoculus.jpg',
            'updated_at' => $now,
        ]);
        DB::table('products')->where('slug', 'super-red-arowana')->update([
            'image' => 'images/products/super-red-arowana.jpg',
            'updated_at' => $now,
        ]);
    }

    public function down(): void
    {
        $channaCategoryId = DB::table('categories')->where('slug', 'channa')->value('id');
        $renames = [
            'black-diamond-stingray' => [
                'slug' => 'channa-pulchra',
                'name' => 'Channa Pulchra',
                'category_id' => $channaCategoryId,
                'description' => 'Ikan cantik dari Myanmar dengan sirip biru metalik dan corak gelap yang kontras.',
                'image' => null,
            ],
            'peacock-bass-blue-azul' => [
                'slug' => 'channa-andrao',
                'name' => 'Channa Andrao',
                'category_id' => $channaCategoryId,
                'description' => 'Snakehead kerdil dengan warna biru elektrik yang menawan.',
                'image' => null,
            ],
            'payara-armatus' => [
                'slug' => 'oscar-albino-tiger',
                'name' => 'Oscar Albino Tiger',
                'description' => 'Oscar albino dengan kombinasi warna putih, jingga, dan corak tiger.',
                'image' => null,
            ],
            'peacock-bass-fogo' => [
                'slug' => 'datz-indo-gold',
                'name' => 'Datz Indo Gold',
                'description' => 'Datnioides dengan bar hitam tegas dan kilau keemasan.',
                'image' => null,
            ],
        ];

        foreach ($renames as $slug => $attributes) {
            DB::table('products')->where('slug', $slug)->update($attributes);
        }

        DB::table('products')->whereIn('slug', ['peacock-bass-monoculus', 'super-red-arowana'])->update(['image' => null]);
        DB::table('categories')->where('slug', 'ikan-pari')->delete();
    }
};
