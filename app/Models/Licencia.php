<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Escuela;

class Licencia extends Model
{
    protected $fillable = [
        'escuela_id',
        'codigo',
        'plan',
        'limite_alumnos',
        'fecha_inicio',
        'fecha_vencimiento',
        'precio',
        'estatus',
        'observaciones',
    ];

    /**
     * La licencia pertenece a una escuela
     */
    public function escuela()
    {
        return $this->belongsTo(Escuela::class);
    }
}
