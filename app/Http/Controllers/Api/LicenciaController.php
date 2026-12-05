<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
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

        if (! $licencia) {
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

        if (now()->greaterThan(
            $licencia->fecha_vencimiento
        )) {
            return response()->json([
                'valida' => false,
                'mensaje' => 'Licencia vencida'
            ]);
        }

        return response()->json([
            'valida' => true,
            'cliente' => $licencia->escuela->nombre ?? '',
            'sistema' => $licencia->sistema->nombre ?? '',
            'plan' => $licencia->plan,
            'vence' => $licencia->fecha_vencimiento,
        ]);
    }
}
