<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activacion extends Model
{
    protected $table = 'activaciones';

    protected $fillable = [
        'licencia_id',
        'equipo_id',
        'hostname',
        'ip',
        'ultima_conexion',
    ];

    protected $casts = [
        'ultima_conexion' => 'datetime',
    ];

    public function licencia()
    {
        return $this->belongsTo(Licencia::class);
    }
}
