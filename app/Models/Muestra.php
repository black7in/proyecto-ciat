<?php

namespace App\Models;

use App\Enums\EstadoMuestra;
use App\Enums\ParteVegetal;
use App\Enums\TipoMuestra;
use App\Enums\TipoSemilla;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Acaro;
use App\Models\Cliente;
use App\Models\Insecto;
use App\Models\Semilla;
use App\Models\Unidades;
use App\Models\Vegetal;


class Muestra extends Model
{
    use HasFactory;

    protected $table = 'muestras';

    protected $fillable = [
        'cliente_id',
        'codigo',
        'fecha_muestreo',
        'fecha_recepcion',
        'tipo',
        'estado',
        'cantidad',
        'unidad_id',
        'observaciones',
        // Subtipos
        'tamano_semilla',
        'semilla_id',
        'parte_vegetal',
        'vegetal_id',
        'insecto_id',
        'acaro_id',
    ];

    /**
     * Casts: enums, fechas y cantidad decimal (2).
     */
    protected $casts = [
        'tipo'           => TipoMuestra::class,
        'estado'         => EstadoMuestra::class,
        'tamano_semilla' => TipoSemilla::class,
        'parte_vegetal'  => ParteVegetal::class,
        'fecha_muestreo' => 'date',
        'fecha_recepcion'=> 'date',
        'cantidad'       => 'decimal:2',
    ];

    /* --------------------------------
     |  Relationships
     | -------------------------------- */

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function unidad()
    {
        // Tabla 'unidades' (catálogo)
        return $this->belongsTo(Unidades::class, 'unidad_id');
    }

    public function semilla()
    {
        return $this->belongsTo(Semilla::class, 'semilla_id');
    }

    public function vegetal()
    {
        return $this->belongsTo(Vegetal::class, 'vegetal_id');
    }

    public function insecto()
    {
        return $this->belongsTo(Insecto::class, 'insecto_id');
    }

    public function acaro()
    {
        return $this->belongsTo(Acaro::class, 'acaro_id');
    }

    /* --------------------------------
     |  Helpers de subtipo
     | -------------------------------- */

    public function isSemilla(): bool
    {
        return $this->tipo === TipoMuestra::SEMILLA;
    }

    public function isVegetal(): bool
    {
        return $this->tipo === TipoMuestra::VEGETAL;
    }

    public function isInsecto(): bool
    {
        return $this->tipo === TipoMuestra::INSECTO;
    }

    public function isAcaro(): bool
    {
        return $this->tipo === TipoMuestra::ACARO;
    }

    public function isSuelo(): bool
    {
        return $this->tipo === TipoMuestra::SUELO;
    }

    /* --------------------------------
     |  Scopes comunes
     | -------------------------------- */

    public function scopeTipo($query, TipoMuestra|string $tipo)
    {
        return $query->where('tipo', $tipo instanceof TipoMuestra ? $tipo->value : $tipo);
    }

    public function scopeEstado($query, EstadoMuestra|string $estado)
    {
        return $query->where('estado', $estado instanceof EstadoMuestra ? $estado->value : $estado);
    }

    public function scopeCodigo($query, string $codigo)
    {
        return $query->where('codigo', trim($codigo));
    }

    /* --------------------------------
     |  Normalizadores / Accessors
     | -------------------------------- */

    /**
     * Normaliza el código a TRIM + MAYÚSCULAS al asignar.
     */
    public function codigo(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => $value === null ? null : mb_strtoupper(trim($value), 'UTF-8')
        );
    }
}
