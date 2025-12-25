<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('history_gaji_rate', function (Blueprint $table) {
            $table->id();
            $table->string('user_id'); // FK
            $table->integer('gaji_perhari')->default(0);
            $table->integer('lembur_perjam')->default(0);
            $table->integer('lembur_perhari')->default(0);
            $table->timestamp('last_updated')->nullable();
            $table->timestamps();

            $table->foreign('user_id')
                  ->references('user_id')
                  ->on('pegawai')
                  ->cascadeOnDelete();

            $table->unique('user_id'); // hanya 1 row per pegawai
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('history_gaji_rate');
    }
};
