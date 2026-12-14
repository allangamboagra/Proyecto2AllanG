<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EquipmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $equipos = [
            ['code' => 'LAB-PC-001', 'name' => 'Laptop Dell Latitude 5420', 'category' => 'Computadoras portátiles'],
            ['code' => 'LAB-PC-002', 'name' => 'Laptop Dell Latitude 5420', 'category' => 'Computadoras portátiles'],
            ['code' => 'LAB-CAM-001', 'name' => 'Cámara Canon EOS Rebel T7', 'category' => 'Cámaras'],
            ['code' => 'LAB-PROY-001', 'name' => 'Proyector Epson PowerLite X41', 'category' => 'Proyectores'],
        ];

        foreach ($equipos as $equipo) {
            DB::table('equipment')->updateOrInsert(
                ['code' => $equipo['code']],
                [
                    'category_id' => DB::table('categories')->where('name', $equipo['category'])->value('id'),
                    'name' => $equipo['name'],
                    'status' => 'disponible',
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
