<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            SettingSeeder::class,
            CategorySeeder::class,
            EquipmentSeeder::class,
        ]);

        $usuarios = [
            ['email' => 'admin@sigel.test', 'name' => 'Administrador', 'rol' => 'admin', 'password' => 'Admin12345'],
            ['email' => 'operador@sigel.test', 'name' => 'Operador', 'rol' => 'operador', 'password' => 'Operador12345'],
        ];

        foreach ($usuarios as $usuario) {
            DB::table('users')->updateOrInsert(
                ['email' => $usuario['email']],
                [
                    'name' => $usuario['name'],
                    'role_id' => DB::table('roles')->where('name', $usuario['rol'])->value('id'),
                    'password' => Hash::make($usuario['password']),
                    'active' => true,
                    'failed_attempts' => 0,
                    'locked_until' => null,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
