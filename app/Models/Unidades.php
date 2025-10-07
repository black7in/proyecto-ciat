<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Unidades extends Model
{
    //
    use HasFactory;

    protected $table = 'unidades';

    protected $fillable = [
        'codigo',
        'nombre',
    ];

    public function muestras()
    {
        return $this->hasMany(Muestra::class, 'unidad_id');
    }
}
