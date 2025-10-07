<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Semilla;

class SemillaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        //Semilla::factory()->count(50)->create();
        $semillas = [
            ['nombre_comun' => 'Maíz',      'nombre_cientifico' => 'Zea mays',            'familia' => 'Poaceae'],
            ['nombre_comun' => 'Arroz',     'nombre_cientifico' => 'Oryza sativa',        'familia' => 'Poaceae'],
            ['nombre_comun' => 'Trigo',     'nombre_cientifico' => 'Triticum aestivum',   'familia' => 'Poaceae'],
            ['nombre_comun' => 'Frijol',    'nombre_cientifico' => 'Phaseolus vulgaris',  'familia' => 'Fabaceae'],
            ['nombre_comun' => 'Soya',      'nombre_cientifico' => 'Glycine max',         'familia' => 'Fabaceae'],
            ['nombre_comun' => 'Papa',      'nombre_cientifico' => 'Solanum tuberosum',   'familia' => 'Solanaceae'],
            ['nombre_comun' => 'Tomate',    'nombre_cientifico' => 'Solanum lycopersicum','familia' => 'Solanaceae'],
            ['nombre_comun' => 'Algodón',   'nombre_cientifico' => 'Gossypium hirsutum',  'familia' => 'Malvaceae'],
            ['nombre_comun' => 'Cebada',    'nombre_cientifico' => 'Hordeum vulgare',     'familia' => 'Poaceae'],
            ['nombre_comun' => 'Sorgo',     'nombre_cientifico' => 'Sorghum bicolor',     'familia' => 'Poaceae'],
        ];

        foreach ($semillas as $semilla) {
            Semilla::firstOrCreate(
                ['nombre_cientifico' => $semilla['nombre_cientifico']], 
                $semilla
            );
        }
    }
}
