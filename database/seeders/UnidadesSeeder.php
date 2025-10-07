<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Unidades;

class UnidadesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
                $unidades = [
            ['codigo' => 'kg', 'nombre' => 'Kilogramo'],
            ['codigo' => 'g',  'nombre' => 'Gramo'],
            ['codigo' => 'mg', 'nombre' => 'Miligramo'],
            ['codigo' => 'l',  'nombre' => 'Litro'],
            ['codigo' => 'ml', 'nombre' => 'Mililitro'],
            ['codigo' => 'ud', 'nombre' => 'Unidad'],
        ];

        foreach ($unidades as $unidad) {
            Unidades::firstOrCreate(['codigo' => $unidad['codigo']], $unidad);
        }
    }
}
