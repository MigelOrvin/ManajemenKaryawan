<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('pegawai_uid_history', function (Blueprint $t) {
            $t->id();
            $t->string('user_id'); // referensi pegawai utama
            $t->string('old_uid_excel')->nullable();
            $t->string('new_uid_excel');
            $t->string('reason')->nullable(); // merged_fingerprint_bug | active_uid_change | manual_adjust | other
            $t->string('source_filename')->nullable();
            $t->timestamp('changed_at')->useCurrent();
            $t->timestamps();
            $t->index(['user_id']);
            $t->index(['old_uid_excel']);
            $t->index(['new_uid_excel']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('pegawai_uid_history');
    }
};