<?php

namespace App\Http\Controllers;

use App\Models\Activacion;
use App\Models\CodigoLicencia;
use App\Models\Escuela;
use App\Models\Licencia;
use App\Models\Plan;
use App\Models\Sistema;
use App\Models\User;
use App\Models\Venta;
use Illuminate\Http\Response;

class BackupController extends Controller
{
    public function exportar()
    {
        $backup = [

            'fecha_backup' => now(),

            'licencias' => Licencia::all(),

            'activaciones' => Activacion::all(),

            'ventas' => Venta::all(),

            'escuelas' => Escuela::all(),

            'sistemas' => Sistema::all(),

            'planes' => Plan::all(),

            'codigos_licencia' => CodigoLicencia::all(),

            'usuarios' => User::all(),

        ];

        $json = json_encode(
            $backup,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
        );

        return response(
            $json,
            200,
            [
                'Content-Type' => 'application/json',
                'Content-Disposition' =>
                    'attachment; filename="backup-control-center-' .
                    now()->format('Y-m-d_H-i-s') .
                    '.json"',
            ]
        );
    }
}