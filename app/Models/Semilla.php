<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Semilla extends Model
{
    use HasFactory;

    protected $table = 'semillas';

    protected $fillable = [
        'nombre_comun',
        'nombre_cientifico',
        'familia',
    ];

    public function muestras()
    {
        return $this->hasMany(Muestra::class, 'semilla_id');
    }
}
