<?php

use Illuminate\Support\Facades\Route;
use App\Models\CodigoLicencia;
use App\Http\Controllers\BackupController;

Route::get('/', function () {
    return view('welcome');
});

Route::get(
    '/backup/exportar',
    [BackupController::class, 'exportar']
);

Route::post(
    '/backup/importar',
    [BackupController::class, 'importar']
);

Route::view(
    '/backup',
    'backup.index'
);


Route::get('/ver-licencia/{codigo}', function ($codigo) {

    $licencia = CodigoLicencia::where(
        'codigo',
        $codigo
    )->firstOrFail();

    return view(
        'licencia-publica',
        compact('licencia')
    );
});
