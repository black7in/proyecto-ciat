<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vegetal extends Model
{
    use HasFactory;

    protected $table = 'vegetales';

    protected $fillable = [
        'nombre_comun',
        'nombre_cientifico',
        'familia',
    ];

    // app/Models/Vegetal.php
    public function muestras()
    {
        return $this->hasMany(Muestra::class, 'vegetal_id');
    }
}
