<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kehadiran_bulanan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');   // relasi ke pegawai.user_id (bukan id autoincrement)
            $table->unsignedSmallInteger('year');
            $table->unsignedTinyInteger('month');
            $table->unsignedSmallInteger('hari_kerja')->default(0);
            $table->unsignedSmallInteger('hari_tidakhadir')->default(0);
            $table->string('source_filename')->nullable();
            $table->timestamps();

            $table->unique(['user_id','year','month'], 'uniq_user_period');
            $table->index(['year','month']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kehadiran_bulanan');
    }
};
