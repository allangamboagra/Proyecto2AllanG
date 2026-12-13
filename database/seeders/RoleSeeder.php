<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['admin', 'operador'] as $name) {
            DB::table('roles')->updateOrInsert(['name' => $name], ['name' => $name]);
        }
    }
}
