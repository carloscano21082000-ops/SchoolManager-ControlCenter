
<?php

use Illuminate\Support\Facades\Route;
use App\Models\CodigoLicencia;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('test');
});


/*
|--------------------------------------------------------------------------
| Ver licencia pública
|--------------------------------------------------------------------------
*/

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
