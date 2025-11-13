<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pegawai', function (Blueprint $t) {
            $t->string('user_id')->primary();   // unique_id hasil matching
            $t->string('nama')->nullable();
            $t->string('departemen')->nullable();
            $t->string('uid_excel')->nullable(); 
            $t->boolean('masih_kerja')->default(true);
            $t->date('terakhir_kerja')->nullable();
            $t->boolean('status_lock_admin')->default(false);
            $t->timestamps();
            $t->unique(['nama', 'uid_excel']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pegawai');
    }
};
