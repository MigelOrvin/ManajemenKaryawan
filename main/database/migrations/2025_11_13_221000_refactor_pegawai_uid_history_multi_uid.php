<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::dropIfExists('pegawai_uid_history');
        
        Schema::create('pegawai_uid_history', function (Blueprint $t) {
            $t->id();
            $t->string('user_id');
            $t->string('uid_excel'); 
            $t->boolean('is_current')->default(false); 
            $t->timestamp('first_seen')->nullable();
            $t->timestamp('last_seen')->nullable();
            $t->string('detection_reason')->nullable(); 
            $t->string('source_filename')->nullable();
            $t->timestamps();
            
            // Index untuk performa
            $t->index(['user_id']);
            $t->index(['uid_excel']);
            $t->unique(['user_id', 'uid_excel']); 
        });
    }

    public function down(): void {
        Schema::dropIfExists('pegawai_uid_history');
        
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