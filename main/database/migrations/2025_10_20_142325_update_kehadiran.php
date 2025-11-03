<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('kehadiran', function (Blueprint $table) {
            // Kolom-kolom (abaikan jika sudah ada di migration lama)
            if (!Schema::hasColumn('kehadiran', 'tanggal')) {
                $table->date('tanggal')->index();
            }
            if (!Schema::hasColumn('kehadiran', 'jam_masuk')) {
                $table->time('jam_masuk')->nullable();
            }
            if (!Schema::hasColumn('kehadiran', 'jam_keluar')) {
                $table->time('jam_keluar')->nullable();
            }
            if (!Schema::hasColumn('kehadiran', 'is_kerja')) {
                $table->boolean('is_kerja')->default(true);
            }
            if (!Schema::hasColumn('kehadiran', 'is_tidakhadir')) {
                $table->boolean('is_tidakhadir')->default(false);
            }
            if (!Schema::hasColumn('kehadiran', 'source_period_from')) {
                $table->date('source_period_from')->nullable()->index();
            }
            if (!Schema::hasColumn('kehadiran', 'source_period_to')) {
                $table->date('source_period_to')->nullable()->index();
            }
            if (!Schema::hasColumn('kehadiran', 'source_filename')) {
                $table->string('source_filename')->nullable();
            }

            // Index unik agar idempoten: satu baris per user per tanggal
            $table->unique(['user_id', 'tanggal'], 'kehadiran_user_tanggal_unique');
        });
    }

    public function down(): void
    {
        Schema::table('kehadiran', function (Blueprint $table) {
            $table->dropUnique('kehadiran_user_tanggal_unique');
            $table->dropColumn([
                'jam_masuk', 'jam_keluar', 'is_kerja', 'is_tidakhadir',
                'tanggal','source_period_from','source_period_to','source_filename'
            ]);
        });
    }
};
