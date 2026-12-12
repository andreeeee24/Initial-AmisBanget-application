<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('orders')->whereIn('status', ['menunggu_pembayaran', 'diproses'])->update([
            'status' => 'menunggu_pengiriman',
        ]);
        DB::table('orders')->whereIn('status', ['dikirim', 'selesai'])->update([
            'status' => 'terkirim',
        ]);
    }

    public function down(): void
    {
        DB::table('orders')->where('status', 'menunggu_pengiriman')->update([
            'status' => 'menunggu_pembayaran',
        ]);
        DB::table('orders')->where('status', 'terkirim')->update([
            'status' => 'dikirim',
        ]);
    }
};
