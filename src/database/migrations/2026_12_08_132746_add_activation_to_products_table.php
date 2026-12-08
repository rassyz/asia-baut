<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Aktivasi QR: QR dibuat saat produk didaftarkan (stok), tetapi
     * baru AKTIF saat produk pertama kali dibeli customer. Tanggal
     * pembelian pun baru diketahui saat aktivasi, jadi kolomnya
     * dibuat nullable. Produk lama yang sudah terdaftar dianggap
     * sudah aktif (di bawah alur lama mereka memang sudah terjual).
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->boolean('is_active')->default(false);
            $table->timestamp('activated_at')->nullable();
            $table->date('purchase_date')->nullable()->change();
        });

        DB::table('products')->update([
            'is_active' => true,
            'activated_at' => DB::raw('purchase_date'),
        ]);
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['is_active', 'activated_at']);
            $table->date('purchase_date')->nullable(false)->change();
        });
    }
};
