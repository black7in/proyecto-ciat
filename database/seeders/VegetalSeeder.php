<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Vegetal;

class VegetalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $vegetales = [
            ['nombre_comun' => 'Lechuga',    'nombre_cientifico' => 'Lactuca sativa',        'familia' => 'Asteraceae'],
            ['nombre_comun' => 'Zanahoria',  'nombre_cientifico' => 'Daucus carota',         'familia' => 'Apiaceae'],
            ['nombre_comun' => 'Brócoli',    'nombre_cientifico' => 'Brassica oleracea var. italica', 'familia' => 'Brassicaceae'],
            ['nombre_comun' => 'Coliflor',   'nombre_cientifico' => 'Brassica oleracea var. botrytis','familia' => 'Brassicaceae'],
            ['nombre_comun' => 'Espinaca',   'nombre_cientifico' => 'Spinacia oleracea',     'familia' => 'Amaranthaceae'],
            ['nombre_comun' => 'Pepino',     'nombre_cientifico' => 'Cucumis sativus',       'familia' => 'Cucurbitaceae'],
            ['nombre_comun' => 'Calabacín',  'nombre_cientifico' => 'Cucurbita pepo',        'familia' => 'Cucurbitaceae'],
            ['nombre_comun' => 'Pimiento',   'nombre_cientifico' => 'Capsicum annuum',       'familia' => 'Solanaceae'],
            ['nombre_comun' => 'Berenjena',  'nombre_cientifico' => 'Solanum melongena',     'familia' => 'Solanaceae'],
            ['nombre_comun' => 'Cebolla',    'nombre_cientifico' => 'Allium cepa',           'familia' => 'Amaryllidaceae'],
            ['nombre_comun' => 'Ajo',        'nombre_cientifico' => 'Allium sativum',        'familia' => 'Amaryllidaceae'],
        ];

        foreach ($vegetales as $vegetal) {
            Vegetal::firstOrCreate(
                ['nombre_cientifico' => $vegetal['nombre_cientifico']], 
                $vegetal
            );
        }
    }
}
