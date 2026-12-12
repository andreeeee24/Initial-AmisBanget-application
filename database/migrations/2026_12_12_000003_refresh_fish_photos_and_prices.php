<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $products = [
            'black-diamond-stingray' => [1250000, 'images/products/black-diamond-stingray.webp'],
            'peacock-bass-blue-azul' => [250000, 'images/products/peacock-bass-blue-azul.webp'],
            'super-red-arowana' => [4000000, 'images/products/super-red-arowana.webp'],
            'peacock-bass-monoculus' => [200000, 'images/products/peacock-bass-monoculus.webp'],
            'payara-armatus' => [750000, 'images/products/payara-armatus.webp'],
            'peacock-bass-fogo' => [300000, 'images/products/peacock-bass-fogo.webp'],
        ];

        foreach ($products as $slug => [$price, $image]) {
            DB::table('products')->where('slug', $slug)->update([
                'price' => $price,
                'image' => $image,
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        $products = [
            'black-diamond-stingray' => [450000, 'images/products/black-diamond-stingray.png'],
            'peacock-bass-blue-azul' => [325000, 'images/products/peacock-bass-blue-azul.jpg'],
            'super-red-arowana' => [2750000, 'images/products/super-red-arowana.jpg'],
            'peacock-bass-monoculus' => [550000, 'images/products/peacock-bass-monoculus.jpg'],
            'payara-armatus' => [185000, 'images/products/payara-armatus.png'],
            'peacock-bass-fogo' => [850000, 'images/products/peacock-bass-fogo.png'],
        ];

        foreach ($products as $slug => [$price, $image]) {
            DB::table('products')->where('slug', $slug)->update([
                'price' => $price,
                'image' => $image,
                'updated_at' => now(),
            ]);
        }
    }
};
