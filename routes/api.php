<?php

use App\Http\Controllers\Api\LicenciaController;
use App\Models\CodigoLicencia;
use App\Models\Licencia;
use Illuminate\Support\Facades\Route;

Route::get('/licencia/{codigo}', function ($codigo) {

    $licencia = CodigoLicencia::where('codigo', $codigo)->first();

    if (!$licencia) {
        return response()->json([
            'valido' => false,
            'mensaje' => 'Código no encontrado',
        ], 404);
    }

    return response()->json([
        'valido' => true,
        'codigo' => $licencia->codigo,
        'plan' => $licencia->plan,
        'limite_alumnos' => $licencia->limite_alumnos,
        'duracion_meses' => $licencia->duracion_meses,
        'dias' => $licencia->dias,
        'precio' => $licencia->precio,
        'usado' => $licencia->usado,
        'fecha_venta' => $licencia->fecha_venta,
    ]);
});

Route::post('/licencia/usar/{codigo}', function ($codigo) {

    $licencia = CodigoLicencia::where(
        'codigo',
        $codigo
    )->first();

    if (!$licencia) {
        return response()->json([
            'ok' => false
        ], 404);
    }

    $licencia->update([
        'usado' => true,
        'fecha_uso' => now(),
    ]);

    return response()->json([
        'ok' => true
    ]);
});

Route::post('/validar-licencia', [
    LicenciaController::class,
    'validar'
]);

Route::get('/debug-licencias', function () {
    return Licencia::all();
});
