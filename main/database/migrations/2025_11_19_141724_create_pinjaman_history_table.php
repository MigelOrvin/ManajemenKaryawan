<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pinjaman_history', function (Blueprint $table) {
            $table->id();
            $table->string('user_id');  // FK
            $table->integer('perubahan'); // + atau - nominal
            $table->string('keterangan')->nullable(); 
            $table->timestamps();

            $table->foreign('user_id')
                  ->references('user_id')
                  ->on('pegawai')
                  ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pinjaman_history');
    }
};
