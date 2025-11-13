<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('uid_conflict_log', function (Blueprint $table) {
            $table->id();
            $table->string('old_uid_excel')->nullable();  
            $table->string('old_name')->nullable();
            $table->string('new_name')->nullable();
            $table->string('new_user_id')->nullable();
            $table->string('action')->nullable(); // 'merged_fingerprint_bug' or null
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('uid_conflict_log');
    }
};
