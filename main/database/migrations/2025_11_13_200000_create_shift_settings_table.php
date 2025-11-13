<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shift_settings', function (Blueprint $t) {
            $t->id();
            $t->string('division')->unique(); // e.g., Admin, Pabrik Cowo, Pabrik Cewe, Ruko
            $t->string('jam_masuk');          // HH:MM:SS
            $t->string('jam_pulang');         // HH:MM:SS
            $t->string('jam_lembur');         // HH:MM:SS (start of overtime window)
            $t->timestamps();
        });

        // Seed defaults for primary divisions (jam lembur = jam pulang + 30 menit)
        DB::table('shift_settings')->insert([
            ['division' => 'Admin',        'jam_masuk' => '08:15:00', 'jam_pulang' => '16:00:00', 'jam_lembur' => '16:30:00', 'created_at'=>now(), 'updated_at'=>now()],
            ['division' => 'Pabrik Cowo',  'jam_masuk' => '07:15:00', 'jam_pulang' => '16:00:00', 'jam_lembur' => '16:30:00', 'created_at'=>now(), 'updated_at'=>now()],
            ['division' => 'Pabrik Cewe',  'jam_masuk' => '07:15:00', 'jam_pulang' => '16:00:00', 'jam_lembur' => '16:30:00', 'created_at'=>now(), 'updated_at'=>now()],
            ['division' => 'Ruko',         'jam_masuk' => '07:15:00', 'jam_pulang' => '16:00:00', 'jam_lembur' => '16:30:00', 'created_at'=>now(), 'updated_at'=>now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('shift_settings');
    }
};
