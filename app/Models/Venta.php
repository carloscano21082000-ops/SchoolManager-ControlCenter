<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $fillable = [
        'escuela_id',
        'concepto',
        'monto',
        'costo_instalacion',
        'total',
        'metodo_pago',
        'fecha_pago',
        'estatus',
        'observaciones',
    ];
public function escuela()
{
    return $this->belongsTo(Escuela::class);
}

}
