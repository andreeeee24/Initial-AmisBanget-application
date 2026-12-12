<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nickname', 60)->nullable()->after('name');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('recipient_name', 120)->nullable()->after('user_id');
            $table->string('payment_status')->default('menunggu_pembayaran')->after('status');
        });

        DB::table('orders')->whereIn('status', ['diproses', 'dikirim', 'selesai'])->update([
            'payment_status' => 'berhasil',
        ]);

        Schema::create('store_settings', function (Blueprint $table) {
            $table->id();
            $table->string('bank_name')->default('');
            $table->string('account_number')->default('');
            $table->string('account_holder')->default('');
            $table->timestamps();
        });

        DB::table('store_settings')->insert([
            'id' => 1,
            'bank_name' => '',
            'account_number' => '',
            'account_holder' => '',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('store_settings');

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['recipient_name', 'payment_status']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('nickname');
        });
    }
};
