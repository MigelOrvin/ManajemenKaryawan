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
            $t->string('division')->unique();
            $t->string('jam_masuk');          // HH:MM:SS
            $t->string('jam_pulang');        
            $t->string('jam_lembur');         
            $t->timestamps();
        });

        DB::table('shift_settings')->insert([
            ['division' => 'Admin',        'jam_masuk' => '08:15:00', 'jam_pulang' => '16:00:00', 'jam_lembur' => '16:30:00', 'created_at'=>now(), 'updated_at'=>now()],
            ['division' => 'Pabrik Cowo',  'jam_masuk' => '07:15:00', 'jam_pulang' => '16:00:00', 'jam_lembur' => '16:30:00', 'created_at'=>now(), 'updated_at'=>now()],
            ['division' => 'Pabrik Cewe',  'jam_masuk' => '07:15:00', 'jam_pulang' => '16:00:00', 'jam_lembur' => '16:30:00', 'created_at'=>now(), 'updated_at'=>now()],
            ['division' => 'Ruko',         'jam_masuk' => '07:15:00', 'jam_pulang' => '16:00:00', 'jam_lembur' => '16:30:00', 'created_at'=>now(), 'updated_at'=>now()],
            ['division' => 'Toko Rumah',   'jam_masuk' => '07:15:00', 'jam_pulang' => '16:00:00', 'jam_lembur' => '16:30:00', 'created_at'=>now(), 'updated_at'=>now()],
            ['division' => 'Toko Abusa',   'jam_masuk' => '07:15:00', 'jam_pulang' => '16:00:00', 'jam_lembur' => '16:30:00', 'created_at'=>now(), 'updated_at'=>now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('shift_settings');
    }
};
