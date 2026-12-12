<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $prices = [
            'black-diamond-stingray' => 15000000,
            'super-red-arowana' => 20000000,
            'payara-armatus' => 12000000,
            'peacock-bass-fogo' => 10000000,
            'african-tigerfish' => 15000000,
            'red-bellied-piranha' => 10000000,
            'black-piranha' => 12000000,
            'african-pike' => 10000000,
            'goliath-tigerfish' => 20000000,
        ];

        foreach ($prices as $slug => $price) {
            DB::table('products')->where('slug', $slug)->update([
                'price' => $price,
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        $prices = [
            'black-diamond-stingray' => 1250000,
            'super-red-arowana' => 4000000,
            'payara-armatus' => 2000000,
            'peacock-bass-fogo' => 1500000,
            'african-tigerfish' => 1250000,
            'red-bellied-piranha' => 1000000,
            'black-piranha' => 1500000,
            'african-pike' => 1500000,
            'goliath-tigerfish' => 2500000,
        ];

        foreach ($prices as $slug => $price) {
            DB::table('products')->where('slug', $slug)->update([
                'price' => $price,
                'updated_at' => now(),
            ]);
        }
    }
};
