<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * anticipacion_max_dias: máximo de días de anticipación con que se
     * puede reservar un equipo (regla individual 8).
     */
    public function run(): void
    {
        DB::table('settings')->updateOrInsert(
            ['key' => 'anticipacion_max_dias'],
            ['value' => '30']
        );
    }
}
