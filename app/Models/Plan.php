<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = [
        'sistema_id',
        'nombre',
        'tipo',
        'limite',
        'precio_1_mes',
        'precio_3_meses',
        'precio_6_meses',
        'precio_12_meses',
        'activo',
    ];

    public function sistema()
    {
        return $this->belongsTo(Sistema::class);
    }
}
