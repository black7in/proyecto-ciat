<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Insecto extends Model
{
    use HasFactory;

    protected $table = 'insectos';

    protected $fillable = [
        'nombre_comun',
        'nombre_cientifico',
        'familia',
    ];

    // app/Models/Insecto.php
    public function muestras()
    {
        return $this->hasMany(Muestra::class, 'insecto_id');
    }
}
