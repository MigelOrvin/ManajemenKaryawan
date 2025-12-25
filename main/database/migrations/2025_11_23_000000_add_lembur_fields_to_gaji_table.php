<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gaji', function (Blueprint $table) {
            $table->integer('hari_lembur')->default(0)->after('gaji_bersih');
            $table->decimal('total_jam_lembur', 8, 2)->default(0)->after('hari_lembur');
        });
    }

    public function down(): void
    {
        Schema::table('gaji', function (Blueprint $table) {
            $table->dropColumn(['hari_lembur', 'total_jam_lembur']);
        });
    }
};
