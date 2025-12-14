<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('checkouts')) {
            Schema::create('checkouts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pelanggan_id')->constrained('pelanggans')->cascadeOnDelete();
                // total_amount = nominal yang benar-benar dibayar pada checkout ini (DP diperbolehkan)
                $table->decimal('total_amount', 16, 2);
                // bukti_path = satu bukti pembayaran untuk seluruh checkout
                $table->string('bukti_path');
                $table->text('keterangan')->nullable();
                $table->enum('status', ['menunggu', 'terverifikasi', 'ditolak'])->default('menunggu');
                $table->timestamps();
            });
        } else {
            // Jika tabel sudah ada, tambahkan kolom yang mungkin belum ada (tanpa FK untuk menghindari konflik data lama)
            Schema::table('checkouts', function (Blueprint $table) {
                if (!Schema::hasColumn('checkouts', 'pelanggan_id')) {
                    // Tambahkan kolom nullable tanpa constraint agar tidak gagal bila data lama tidak valid
                    $table->unsignedBigInteger('pelanggan_id')->nullable()->after('id');
                    $table->index('pelanggan_id');
                    // Jika di masa depan ingin menambahkan FK, lakukan dengan migrasi terpisah setelah backfill data.
                }
                if (!Schema::hasColumn('checkouts', 'total_amount')) {
                    $table->decimal('total_amount', 16, 2)->nullable()->after('pelanggan_id');
                }
                if (!Schema::hasColumn('checkouts', 'bukti_path')) {
                    $table->string('bukti_path')->nullable()->after('total_amount');
                }
                if (!Schema::hasColumn('checkouts', 'keterangan')) {
                    $table->text('keterangan')->nullable()->after('bukti_path');
                }
                if (!Schema::hasColumn('checkouts', 'status')) {
                    // Catatan: perubahan tipe enum existing tidak ditangani di sini untuk menjaga kompatibilitas
                    $table->enum('status', ['menunggu', 'terverifikasi', 'ditolak'])->default('menunggu')->after('keterangan');
                }
                if (!Schema::hasColumn('checkouts', 'created_at')) {
                    $table->timestamps();
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('checkouts');
    }
};
