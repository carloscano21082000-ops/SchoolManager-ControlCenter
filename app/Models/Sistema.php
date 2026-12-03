<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sistema extends Model
{
    protected $fillable = [
        'nombre',
        'codigo',
        'tipo_licencia',
        'descripcion',
        'activo',
    ];

    public function planes()
    {
        return $this->hasMany(Plan::class);
    }
}
