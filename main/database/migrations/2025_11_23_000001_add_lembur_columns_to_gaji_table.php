<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gaji', function (Blueprint $table) {
            if (!Schema::hasColumn('gaji', 'hari_lembur')) {
                $table->integer('hari_lembur')->default(0)->after('gaji_bersih');
            }
            if (!Schema::hasColumn('gaji', 'total_jam_lembur')) {
                $table->decimal('total_jam_lembur', 8, 2)->default(0)->after('hari_lembur');
            }
        });
    }

    public function down(): void
    {
        Schema::table('gaji', function (Blueprint $table) {
            if (Schema::hasColumn('gaji', 'total_jam_lembur')) {
                $table->dropColumn('total_jam_lembur');
            }
            if (Schema::hasColumn('gaji', 'hari_lembur')) {
                $table->dropColumn('hari_lembur');
            }
        });
    }
};
