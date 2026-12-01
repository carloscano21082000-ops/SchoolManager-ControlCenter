<?php

use Illuminate\Support\Facades\Route;
use App\Models\CodigoLicencia;

Route::get('/', function () {
    return view('welcome');
});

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
