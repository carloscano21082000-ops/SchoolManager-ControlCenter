<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Licencia;
use App\Models\Venta;

class Escuela extends Model
{
    protected $fillable = [
        'nombre',
        'director',
        'telefono',
        'correo',
        'ciudad',
        'estado',
        'direccion',
        'estatus',
    ];

    /**
     * Una escuela tiene muchas licencias
     */
    public function licencias()
    {
        return $this->hasMany(Licencia::class);
    }

    /**
     * Una escuela tiene muchas ventas
     */
    public function ventas()
    {
        return $this->hasMany(Venta::class);
    }
}
