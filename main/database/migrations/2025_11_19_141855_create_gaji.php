<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gaji', function (Blueprint $table) {
            $table->id();
            $table->string('user_id'); // FK ke pegawai
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');

            $table->integer('gaji_kotor')->default(0);
            $table->integer('gaji_bersih')->default(0);

            $table->boolean('sudah_dibayar')->default(false);
            $table->timestamp('tanggal_dibayar')->nullable();
            $table->string('catatan')->nullable();

            $table->timestamps();

            $table->foreign('user_id')
                ->references('user_id')
                ->on('pegawai')
                ->cascadeOnDelete();

            // Mencegah duplikasi periode yang 100% sama
            $table->unique(['user_id', 'tanggal_mulai', 'tanggal_selesai']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gaji');
    }
};
