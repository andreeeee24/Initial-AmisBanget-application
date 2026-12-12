<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $prices = [
            'peacock-bass-blue-azul' => 1250000,
            'peacock-bass-monoculus' => 1200000,
            'payara-armatus' => 2000000,
            'peacock-bass-fogo' => 1500000,
            'giant-snakehead' => 2000000,
            'wolf-fish-aimara' => 2500000,
            'alligator-gar' => 1500000,
            'red-bellied-piranha' => 1000000,
            'black-piranha' => 1500000,
            'freshwater-barracuda' => 1200000,
            'african-pike' => 1500000,
            'helicopter-catfish' => 1000000,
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
            'peacock-bass-blue-azul' => 250000,
            'peacock-bass-monoculus' => 200000,
            'payara-armatus' => 750000,
            'peacock-bass-fogo' => 300000,
            'giant-snakehead' => 350000,
            'wolf-fish-aimara' => 950000,
            'alligator-gar' => 250000,
            'red-bellied-piranha' => 125000,
            'black-piranha' => 350000,
            'freshwater-barracuda' => 250000,
            'african-pike' => 400000,
            'helicopter-catfish' => 125000,
        ];

        foreach ($prices as $slug => $price) {
            DB::table('products')->where('slug', $slug)->update([
                'price' => $price,
                'updated_at' => now(),
            ]);
        }
    }
};
