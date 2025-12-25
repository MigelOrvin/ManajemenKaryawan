<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Refactor gaji table: add uang_makan, uang_aktif, uang_lembur, uang_minggu, total_kotor, and remove catatan.
     * Refactor history_gaji_rate table: add uang_makan, uang_aktif (default 60000), uang_minggu.
     */
    public function up(): void
    {
        // Update tabel gaji
        Schema::table('gaji', function (Blueprint $table) {
            // Tambah kolom baru untuk komponen gaji
            if (!Schema::hasColumn('gaji', 'uang_makan')) {
                $table->integer('uang_makan')->default(0)->after('gaji_kotor');
            }
            if (!Schema::hasColumn('gaji', 'uang_aktif')) {
                $table->integer('uang_aktif')->default(0)->after('uang_makan');
            }
            if (!Schema::hasColumn('gaji', 'uang_lembur')) {
                $table->integer('uang_lembur')->default(0)->after('uang_aktif');
            }
            if (!Schema::hasColumn('gaji', 'uang_minggu')) {
                $table->integer('uang_minggu')->default(0)->after('uang_lembur');
            }
            if (!Schema::hasColumn('gaji', 'total_kotor')) {
                $table->integer('total_kotor')->default(0)->after('uang_minggu');
            }
            if (!Schema::hasColumn('gaji', 'bayar_pinjaman')) {
                $table->integer('bayar_pinjaman')->default(0)->after('total_kotor');
            }
            
            // Hapus kolom catatan jika ada
            if (Schema::hasColumn('gaji', 'catatan')) {
                $table->dropColumn('catatan');
            }
        });

        // Update tabel history_gaji_rate
        Schema::table('history_gaji_rate', function (Blueprint $table) {
            if (!Schema::hasColumn('history_gaji_rate', 'uang_makan')) {
                $table->integer('uang_makan')->default(0)->after('lembur_perhari');
            }
            if (!Schema::hasColumn('history_gaji_rate', 'uang_aktif')) {
                $table->integer('uang_aktif')->default(60000)->after('uang_makan');
            }
            if (!Schema::hasColumn('history_gaji_rate', 'uang_minggu')) {
                $table->integer('uang_minggu')->default(0)->after('uang_aktif');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Rollback tabel gaji
        Schema::table('gaji', function (Blueprint $table) {
            if (Schema::hasColumn('gaji', 'bayar_pinjaman')) {
                $table->dropColumn('bayar_pinjaman');
            }
            if (Schema::hasColumn('gaji', 'total_kotor')) {
                $table->dropColumn('total_kotor');
            }
            if (Schema::hasColumn('gaji', 'uang_minggu')) {
                $table->dropColumn('uang_minggu');
            }
            if (Schema::hasColumn('gaji', 'uang_lembur')) {
                $table->dropColumn('uang_lembur');
            }
            if (Schema::hasColumn('gaji', 'uang_aktif')) {
                $table->dropColumn('uang_aktif');
            }
            if (Schema::hasColumn('gaji', 'uang_makan')) {
                $table->dropColumn('uang_makan');
            }
            
            // Restore catatan column
            if (!Schema::hasColumn('gaji', 'catatan')) {
                $table->string('catatan')->nullable();
            }
        });

        // Rollback tabel history_gaji_rate
        Schema::table('history_gaji_rate', function (Blueprint $table) {
            if (Schema::hasColumn('history_gaji_rate', 'uang_minggu')) {
                $table->dropColumn('uang_minggu');
            }
            if (Schema::hasColumn('history_gaji_rate', 'uang_aktif')) {
                $table->dropColumn('uang_aktif');
            }
            if (Schema::hasColumn('history_gaji_rate', 'uang_makan')) {
                $table->dropColumn('uang_makan');
            }
        });
    }
};
