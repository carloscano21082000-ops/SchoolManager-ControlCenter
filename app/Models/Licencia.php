<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Licencia extends Model
{
    /*
    |--------------------------------------------------------------------------
    | Estados de licencia
    |--------------------------------------------------------------------------
    */

    const DISPONIBLE = 'disponible';

    const VENDIDA = 'vendida';

    const ACTIVA = 'activa';

    const VENCIDA = 'vencida';

    const CANCELADA = 'cancelada';

    /*
    |--------------------------------------------------------------------------
    | Asignación masiva
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'escuela_id',
        'sistema_id',
        'codigo',
        'plan',
        'duracion_meses',
        'limite_alumnos',
        'cantidad_dispositivos',
        'fecha_inicio',
        'fecha_vencimiento',
        'precio',
        'estatus',
        'fecha_venta',
        'observaciones',
    ];

    /*
    |--------------------------------------------------------------------------
    | Conversión automática
    |--------------------------------------------------------------------------
    */

    protected $casts = [
        'fecha_inicio' => 'datetime',
        'fecha_vencimiento' => 'datetime',
        'duracion_meses' => 'integer',
        'limite_alumnos' => 'integer',
        'cantidad_dispositivos' => 'integer',
        'precio' => 'decimal:2',
        'fecha_venta' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relaciones
    |--------------------------------------------------------------------------
    */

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

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function estaDisponible(): bool
    {
        return $this->estatus === self::DISPONIBLE;
    }

    public function estaVendida(): bool
    {
        return $this->estatus === self::VENDIDA;
    }

    public function estaActiva(): bool
    {
        return $this->estatus === self::ACTIVA;
    }

    public function estaVencida(): bool
    {
        return $this->estatus === self::VENCIDA;
    }

    public function estaCancelada(): bool
    {
        return $this->estatus === self::CANCELADA;
    }
}