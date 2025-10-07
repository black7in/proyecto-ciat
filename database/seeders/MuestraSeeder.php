<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Muestra;
use App\Models\Cliente;
use App\Models\Unidades;
use App\Models\Semilla;
use App\Models\Vegetal;
use App\Models\Insecto;
use App\Models\Acaro;


class MuestraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
                // Asegurar dependencias mínimas (por si se corren seeders sueltos)
        if (Cliente::count() === 0) {
            Cliente::factory()->count(20)->create();
        }

        // Si tu catálogo fijo no está, no es crítico; la factory ya deja nulls.
        // Pero mejor avisar en logs:
        if (Unidades::count() === 0) {
            $this->command?->warn('No hay unidades; cantidad quedará sin unidad en algunas muestras.');
        }
        if (Semilla::count() === 0) {
            $this->command?->warn('No hay semillas; las muestras tipo semilla quedarán sin referencia.');
        }
        if (Vegetal::count() === 0) {
            $this->command?->warn('No hay vegetales; las muestras tipo vegetal quedarán sin referencia.');
        }
        if (Insecto::count() === 0) {
            $this->command?->warn('No hay insectos; las muestras tipo insecto quedarán sin referencia.');
        }
        if (Acaro::count() === 0) {
            $this->command?->warn('No hay ácaros; las muestras tipo ácaro quedarán sin referencia.');
        }

        // Distribución por tipo (ajusta a tu realidad)
        $total = 300;

        $lotes = [
            'semilla' => 0.35,  // 35%
            'vegetal' => 0.30,  // 30%
            'insecto' => 0.20,  // 20%
            'acaro'   => 0.15,  // 15%
        ];

        $resto = $total;
        foreach ($lotes as $tipo => $ratio) {
            $qty = (int) floor($total * $ratio);
            $resto -= $qty;

            Muestra::factory()
                ->state(['tipo' => $tipo])
                ->count($qty)
                ->create();
        }

        // Si por redondeo sobran
        if ($resto > 0) {
            Muestra::factory()->count($resto)->create();
        }
    }
}
