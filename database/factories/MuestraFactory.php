<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Muestra;
use App\Models\Cliente;
use App\Models\Unidades;
use App\Models\Semilla;
use App\Models\Vegetal;
use App\Models\Insecto;
use App\Models\Acaro;
use App\Enums\EstadoMuestra;
use App\Enums\TipoMuestra;
use App\Enums\TipoSemilla;
use App\Enums\ParteVegetal;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Muestra>
 */
class MuestraFactory extends Factory
{
    protected $model = Muestra::class;

    public function definition(): array
    {
        // Fecha de recepción en los últimos 60 días
        $fechaRecepcion = fake()->dateTimeBetween('-60 days', 'now');
        // Fecha de muestreo anterior (dentro de 7 días previos), o null
        $fechaMuestreo  = fake()->boolean(70)
            ? fake()->dateTimeBetween((clone $fechaRecepcion)->modify('-7 days'), $fechaRecepcion)
            : null;

        $estados = array_column(EstadoMuestra::cases(), 'value');
        $tipos   = array_column(TipoMuestra::cases(), 'value');

        // Distribución de estados (más realista)
        $estado = fake()->randomElement([
            EstadoMuestra::RECIBIDA->value,
            EstadoMuestra::EN_PROCESO->value,
            EstadoMuestra::EN_PROCESO->value,
            EstadoMuestra::FINALIZADA->value,
            EstadoMuestra::REPORTADA->value,
            EstadoMuestra::RECHAZADA->value,
        ]);

        return [
            // Relación
            'cliente_id'       => Cliente::factory(),

            // Código visible único: MUE-YYYY-XXXX
            'codigo'           => 'MUE-' . date('Y', $fechaRecepcion->getTimestamp()) . '-' . str_pad((string) fake()->unique()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),

            // Fechas
            'fecha_muestreo'   => $fechaMuestreo?->format('Y-m-d'),
            'fecha_recepcion'  => $fechaRecepcion->format('Y-m-d'),

            // Enums
            'tipo'             => fake()->randomElement($tipos),
            'estado'           => in_array($estado, $estados, true) ? $estado : EstadoMuestra::RECIBIDA->value,

            // Cantidad y unidad (opcionales, pero coherentes)
            'cantidad'         => fake()->boolean(75) ? fake()->randomFloat(2, 0.1, 5000) : null,
            'unidad_id'        => function () {
                return Unidades::query()->inRandomOrder()->value('id'); // null si no hay
            },

            'observaciones'    => fake()->optional()->sentence(),

            // Subtipos (se completan en afterMaking/afterCreating)
            'tamano_semilla'   => null,
            'semilla_id'       => null,

            'parte_vegetal'    => null,
            'vegetal_id'       => null,

            'insecto_id'       => null,
            'acaro_id'         => null,
        ];
    }

    public function configure()
    {
        return $this
            ->afterMaking(function (Muestra $muestra) {
                $this->hydrateSubtype($muestra, false);
            })
            ->afterCreating(function (Muestra $muestra) {
                $this->hydrateSubtype($muestra, true);
                $muestra->save();
            });
    }

    /**
     * Completa campos de subtipos según $muestra->tipo
     */
    protected function hydrateSubtype(Muestra $muestra, bool $persisted): void
    {
        $tipo = $muestra->tipo;

        // Normalizamos valores esperados (ajusta si tus enums usan otros nombres)
        switch ($tipo) {
            case 'semilla':
                // tamaño (enum TipoSemilla) y referencia a semilla
                $muestra->tamano_semilla = fake()->randomElement(array_column(TipoSemilla::cases(), 'value'));
                $muestra->semilla_id = $this->pickId(Semilla::class);
                // Limpiar otros subtipos
                $muestra->parte_vegetal = null;
                $muestra->vegetal_id = null;
                $muestra->insecto_id = null;
                $muestra->acaro_id = null;
                break;

            case 'vegetal':
                $muestra->parte_vegetal = fake()->randomElement(array_column(ParteVegetal::cases(), 'value'));
                $muestra->vegetal_id = $this->pickId(Vegetal::class);
                $muestra->tamano_semilla = null;
                $muestra->semilla_id = null;
                $muestra->insecto_id = null;
                $muestra->acaro_id = null;
                break;

            case 'insecto':
                $muestra->insecto_id = $this->pickId(Insecto::class);
                $muestra->tamano_semilla = null;
                $muestra->semilla_id = null;
                $muestra->parte_vegetal = null;
                $muestra->vegetal_id = null;
                $muestra->acaro_id = null;
                break;

            case 'acaro':
                $muestra->acaro_id = $this->pickId(Acaro::class);
                $muestra->tamano_semilla = null;
                $muestra->semilla_id = null;
                $muestra->parte_vegetal = null;
                $muestra->vegetal_id = null;
                $muestra->insecto_id = null;
                break;

            default:
                // Si tu enum tiene otros tipos (suelo, agua, etc.), se dejan todos los subcampos null.
                $muestra->tamano_semilla = null;
                $muestra->semilla_id = null;
                $muestra->parte_vegetal = null;
                $muestra->vegetal_id = null;
                $muestra->insecto_id = null;
                $muestra->acaro_id = null;
                break;
        }
    }

    /**
     * Toma un id aleatorio de un modelo o retorna null si no existe.
     */
    protected function pickId(string $modelClass): ?int
    {
        /** @var \Illuminate\Database\Eloquent\Model $modelClass */
        return $modelClass::query()->inRandomOrder()->value('id');
    }

    // --- STATES útiles (por si quieres forzar tipos)

    public function semilla(): static
    {
        return $this->state(fn () => ['tipo' => 'semilla']);
    }

    public function vegetal(): static
    {
        return $this->state(fn () => ['tipo' => 'vegetal']);
    }

    public function insecto(): static
    {
        return $this->state(fn () => ['tipo' => 'insecto']);
    }

    public function acaro(): static
    {
        return $this->state(fn () => ['tipo' => 'acaro']);
    }
}
