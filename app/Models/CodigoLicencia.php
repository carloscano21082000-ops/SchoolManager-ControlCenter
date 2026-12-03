<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CodigoLicencia extends Model
{
    protected $table = 'codigos_licencia';

    protected $fillable = [
        'codigo',
        'sistema_id',
        'plan',
        'dias',
        'limite_alumnos',
        'duracion_meses',
        'usado',
        'fecha_uso',
        'usuario_uso',
        'cliente',
        'telefono',
        'fecha_venta',
        'precio',
    ];

    protected $casts = [
        'usado' => 'boolean',
        'fecha_uso' => 'datetime',
        'fecha_venta' => 'date',
        'precio' => 'decimal:2',
    ];

    public function sistema()
    {
        return $this->belongsTo(Sistema::class);
    }
}
