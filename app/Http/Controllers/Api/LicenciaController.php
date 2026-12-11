<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Activacion;
use App\Models\Licencia;
use Illuminate\Http\Request;

class LicenciaController extends Controller
{
    public function validar(Request $request)
    {
        $licencia = Licencia::where(
            'codigo',
            $request->codigo
        )->first();

        if (!$licencia) {
            return response()->json([
                'valida' => false,
                'mensaje' => 'Licencia inexistente'
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Primera activación
        |--------------------------------------------------------------------------
        */

        if ($licencia->estatus === Licencia::DISPONIBLE) {

            $licencia->estatus = Licencia::ACTIVA;

            $licencia->fecha_inicio = now();

            $licencia->fecha_vencimiento =
                now()->addMonths(
                    $licencia->duracion_meses ?? 12
                );

            $licencia->save();
        }

        /*
        |--------------------------------------------------------------------------
        | Validar estado
        |--------------------------------------------------------------------------
        */

        if (
            $licencia->estatus !== Licencia::ACTIVA
        ) {
            return response()->json([
                'valida' => false,
                'mensaje' => 'Licencia inactiva'
            ]);
        }

        if (
            now()->greaterThan(
                $licencia->fecha_vencimiento
            )
        ) {
            return response()->json([
                'valida' => false,
                'mensaje' => 'Licencia vencida'
            ]);
        }

        $equipoId = $request->equipo_id;
        $hostname = $request->hostname;

        if ($equipoId) {

            $activacion = Activacion::where(
                'licencia_id',
                $licencia->id
            )->first();

            if (!$activacion) {

                Activacion::create([
                    'licencia_id' => $licencia->id,
                    'equipo_id' => $equipoId,
                    'hostname' => $hostname,
                    'ip' => $request->ip(),
                    'ultima_conexion' => now(),
                ]);

            } elseif (
                $activacion->equipo_id !== $equipoId
            ) {

                return response()->json([
                    'valida' => false,
                    'mensaje' => 'Licencia activada en otro equipo'
                ]);

            } else {

                $activacion->update([
                    'hostname' => $hostname,
                    'ip' => $request->ip(),
                    'ultima_conexion' => now(),
                ]);
            }
        }

        return response()->json([
            'valida' => true,

            'cliente' =>
                $licencia->escuela->nombre ?? '',

            'sistema' =>
                $licencia->sistema->nombre ?? '',

            'plan' =>
                $licencia->plan,

            'precio' =>
                $licencia->precio,

            'duracion_meses' =>
                $licencia->duracion_meses,

            'cantidad_dispositivos' =>
                $licencia->cantidad_dispositivos,

            'limite_alumnos' =>
                $licencia->limite_alumnos ?? 0,

            'vence' =>
                $licencia->fecha_vencimiento,
        ]);
    }
}