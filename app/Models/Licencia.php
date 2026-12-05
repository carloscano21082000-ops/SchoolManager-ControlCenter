<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Licencia extends Model
{
    protected $fillable = [
        'escuela_id',
        'sistema_id',
        'codigo',
        'plan',
        'limite_alumnos',
        'fecha_inicio',
        'fecha_vencimiento',
        'precio',
        'estatus',
        'observaciones',
    ];

    public function escuela()
    {
        return $this->belongsTo(Escuela::class);
    }

    public function sistema()
    {
        return $this->belongsTo(Sistema::class);
    }

    public function activaciones()
    {
        return $this->hasMany(Activacion::class);
    }
}
