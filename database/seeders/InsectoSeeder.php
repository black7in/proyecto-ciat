<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Insecto;

class InsectoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $insectos = [
            ['nombre_comun' => 'Pulgón verde',     'nombre_cientifico' => 'Myzus persicae',       'familia' => 'Aphididae'],
            ['nombre_comun' => 'Mosca blanca',     'nombre_cientifico' => 'Bemisia tabaci',       'familia' => 'Aleyrodidae'],
            ['nombre_comun' => 'Gusano cogollero', 'nombre_cientifico' => 'Spodoptera frugiperda','familia' => 'Noctuidae'],
            ['nombre_comun' => 'Escarabajo de la papa', 'nombre_cientifico' => 'Leptinotarsa decemlineata', 'familia' => 'Chrysomelidae'],
            ['nombre_comun' => 'Minador de hojas','nombre_cientifico' => 'Liriomyza trifolii',    'familia' => 'Agromyzidae'],
            ['nombre_comun' => 'Trips de las flores','nombre_cientifico' => 'Frankliniella occidentalis','familia' => 'Thripidae'],
            ['nombre_comun' => 'Mosca de la fruta','nombre_cientifico' => 'Ceratitis capitata',   'familia' => 'Tephritidae'],
            ['nombre_comun' => 'Langosta migratoria','nombre_cientifico' => 'Locusta migratoria', 'familia' => 'Acrididae'],
            ['nombre_comun' => 'Chinche verde',    'nombre_cientifico' => 'Nezara viridula',      'familia' => 'Pentatomidae'],
            ['nombre_comun' => 'Mariquita',        'nombre_cientifico' => 'Coccinella septempunctata','familia' => 'Coccinellidae'], // benéfico
        ];

        foreach ($insectos as $insecto) {
            Insecto::firstOrCreate(
                ['nombre_cientifico' => $insecto['nombre_cientifico']], 
                $insecto
            );
        }
    }
}
