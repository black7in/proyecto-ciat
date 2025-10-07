<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Acaro;

class AcaroSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $acaros = [
            // Plagas agrícolas importantes
            ['nombre_comun' => 'Araña roja',        'nombre_cientifico' => 'Tetranychus urticae',   'familia' => 'Tetranychidae'],
            ['nombre_comun' => 'Ácaro marrón de los cítricos', 'nombre_cientifico' => 'Eutetranychus orientalis', 'familia' => 'Tetranychidae'],
            ['nombre_comun' => 'Ácaro blanco del tomate',      'nombre_cientifico' => 'Polyphagotarsonemus latus', 'familia' => 'Tarsonemidae'],
            ['nombre_comun' => 'Ácaro del bulbo',   'nombre_cientifico' => 'Rhizoglyphus robini',  'familia' => 'Acaridae'],
            ['nombre_comun' => 'Ácaro de la vid',   'nombre_cientifico' => 'Calepitrimerus vitis', 'familia' => 'Eriophyidae'],

            // Benéficos (depredadores)
            ['nombre_comun' => 'Ácaro depredador',  'nombre_cientifico' => 'Phytoseiulus persimilis','familia' => 'Phytoseiidae'],
            ['nombre_comun' => 'Ácaro depredador de trips', 'nombre_cientifico' => 'Amblyseius swirskii', 'familia' => 'Phytoseiidae'],
        ];

        foreach ($acaros as $acaro) {
            Acaro::firstOrCreate(
                ['nombre_cientifico' => $acaro['nombre_cientifico']], 
                $acaro
            );
        }
    }
}
