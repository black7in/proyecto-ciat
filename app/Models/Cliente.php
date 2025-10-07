<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cliente extends Model
{
    //
    use HasFactory;
    protected $fillable = ['nombre', 'apellido', 'direccion', 'cel', 'email'];

    public function muestras()
    {
        return $this->hasMany(\App\Models\Muestra::class);
    }
}
