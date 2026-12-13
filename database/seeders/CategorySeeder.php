<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categorias = [
            ['name' => 'Computadoras portátiles', 'max_loan_days' => 3],
            ['name' => 'Cámaras', 'max_loan_days' => 2],
            ['name' => 'Proyectores', 'max_loan_days' => 1],
        ];

        foreach ($categorias as $categoria) {
            DB::table('categories')->updateOrInsert(
                ['name' => $categoria['name']],
                [
                    'max_loan_days' => $categoria['max_loan_days'],
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
