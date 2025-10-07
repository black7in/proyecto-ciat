<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Acaro extends Model
{
    use HasFactory;

    protected $table = 'acaros';

    protected $fillable = [
        'nombre_comun',
        'nombre_cientifico',
        'familia',
    ];

    // app/Models/Acaro.php
    public function muestras()
    {
        return $this->hasMany(Muestra::class, 'acaro_id');
    }
}
