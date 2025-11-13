<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // Drop old transition-based table
        Schema::dropIfExists('pegawai_uid_history');
        
        // Create new multi-UID tracking table (one row per UID variant)
        Schema::create('pegawai_uid_history', function (Blueprint $t) {
            $t->id();
            $t->string('user_id'); // referensi pegawai utama
            $t->string('uid_excel'); // UID yang pernah dipakai
            $t->boolean('is_current')->default(false); // apakah ini UID aktif sekarang
            $t->timestamp('first_seen')->nullable(); // pertama kali UID ini muncul
            $t->timestamp('last_seen')->nullable(); // terakhir kali UID ini dipakai
            $t->string('detection_reason')->nullable(); // active_uid_change | merged_fingerprint_bug | initial
            $t->string('source_filename')->nullable();
            $t->timestamps();
            
            // Index untuk performa
            $t->index(['user_id']);
            $t->index(['uid_excel']);
            $t->unique(['user_id', 'uid_excel']); // satu user tidak boleh punya duplikat UID di history
        });
    }

    public function down(): void {
        Schema::dropIfExists('pegawai_uid_history');
        
        // Restore old schema (opsional, kalau butuh rollback)
        Schema::create('pegawai_uid_history', function (Blueprint $t) {
            $t->id();
            $t->string('user_id');
            $t->string('old_uid_excel')->nullable();
            $t->string('new_uid_excel');
            $t->string('reason')->nullable();
            $t->string('source_filename')->nullable();
            $t->timestamp('changed_at')->useCurrent();
            $t->timestamps();
            $t->index(['user_id']);
            $t->index(['old_uid_excel']);
            $t->index(['new_uid_excel']);
        });
    }
};