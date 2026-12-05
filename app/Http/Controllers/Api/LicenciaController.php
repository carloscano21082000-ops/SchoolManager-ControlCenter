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

        if ($licencia->estatus !== 'activa') {
            return response()->json([
                'valida' => false,
                'mensaje' => 'Licencia inactiva'
            ]);
        }

        if (now()->greaterThan($licencia->fecha_vencimiento)) {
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

return response()->json([
    'licencia_id' => $licencia->id,
    'activacion' => $activacion,
    'equipo_enviado' => $equipoId,
]);

            if (!$activacion) {

                Activacion::create([
                    'licencia_id'      => $licencia->id,
                    'equipo_id'        => $equipoId,
                    'hostname'         => $hostname,
                    'ip'               => $request->ip(),
                    'ultima_conexion'  => now(),
                ]);

            } elseif ($activacion->equipo_id !== $equipoId) {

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
    'cliente' => $licencia->escuela->nombre ?? '',
    'sistema' => $licencia->sistema->nombre ?? '',
    'plan' => $licencia->plan,

    // IMPORTANTE PARA SCHOOLMANAGER
    'limite_alumnos' => $licencia->limite_alumnos ?? 0,

    'vence' => $licencia->fecha_vencimiento,
]);
    }
}
