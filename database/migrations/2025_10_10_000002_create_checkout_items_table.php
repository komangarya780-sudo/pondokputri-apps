<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('checkout_items')) {
            Schema::create('checkout_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('checkout_id')->constrained('checkouts')->cascadeOnDelete();
                $table->foreignId('reservasi_id')->constrained('reservasis')->cascadeOnDelete();
                // diisi saat verifikasi sebagai catatan berapa yang dialokasikan ke reservasi ini dari checkout
                $table->decimal('allocated_amount', 16, 2)->nullable();
                $table->timestamps();
                $table->unique(['checkout_id', 'reservasi_id']);
            });
        } else {
            // Jika tabel sudah ada, coba tambahkan kolom/unique bila belum ada
            Schema::table('checkout_items', function (Blueprint $table) {
                if (!Schema::hasColumn('checkout_items', 'allocated_amount')) {
                    $table->decimal('allocated_amount', 16, 2)->nullable()->after('reservasi_id');
                }
                // Pengecekan index unik tidak sederhana tanpa Doctrine; lewati agar aman.
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('checkout_items');
    }
};
