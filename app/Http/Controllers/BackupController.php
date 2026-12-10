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
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BackupController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Exportar respaldo
    |--------------------------------------------------------------------------
    */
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

    /*
    |--------------------------------------------------------------------------
    | Importar respaldo
    |--------------------------------------------------------------------------
    */
    public function importar(Request $request)
    {
        $request->validate([
            'archivo' => 'required|file|mimes:json',
        ]);

        $contenido = file_get_contents(
            $request->file('archivo')->getRealPath()
        );

        $datos = json_decode($contenido, true);

        if (!$datos) {

            return redirect('/backup')
                ->with(
                    'error',
                    'Archivo JSON inválido.'
                );
        }

        DB::beginTransaction();

        try {

            /*
            |--------------------------------------------------------------------------
            | Limpiar datos restaurables
            |--------------------------------------------------------------------------
            */

            Activacion::query()->delete();
            Venta::query()->delete();
            Licencia::query()->delete();

            /*
            |--------------------------------------------------------------------------
            | Restaurar licencias
            |--------------------------------------------------------------------------
            */

            foreach ($datos['licencias'] ?? [] as $item) {

                Licencia::create([

                    'escuela_id' => $item['escuela_id'] ?? null,

                    'sistema_id' => $item['sistema_id'] ?? null,

                    'codigo' => $item['codigo'] ?? null,

                    'plan' => $item['plan'] ?? null,

                    'duracion_meses' => $item['duracion_meses'] ?? null,

                    'limite_alumnos' => $item['limite_alumnos'] ?? null,

                    'cantidad_dispositivos' => $item['cantidad_dispositivos'] ?? null,

                    'fecha_inicio' => $item['fecha_inicio'] ?? null,

                    'fecha_vencimiento' => $item['fecha_vencimiento'] ?? null,

                    'precio' => $item['precio'] ?? 0,

                    'estatus' => $item['estatus'] ?? 'disponible',

                    'fecha_venta' => $item['fecha_venta'] ?? null,

                    'observaciones' => $item['observaciones'] ?? null,
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | Restaurar activaciones
            |--------------------------------------------------------------------------
            */

            foreach ($datos['activaciones'] ?? [] as $item) {

                Activacion::create([

                    'licencia_id' => $item['licencia_id'] ?? null,

                    'equipo_id' => $item['equipo_id'] ?? null,

                    'hostname' => $item['hostname'] ?? null,

                    'ip' => $item['ip'] ?? null,

                    'ultima_conexion' =>
                        $item['ultima_conexion'] ?? now(),
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | Restaurar ventas
            |--------------------------------------------------------------------------
            */

            foreach ($datos['ventas'] ?? [] as $item) {

                Venta::create($item);
            }

            DB::commit();

            return redirect('/backup')
                ->with(
                    'success',
                    '✅ Respaldo restaurado correctamente.'
                );

        } catch (\Exception $e) {

            DB::rollBack();

            return redirect('/backup')
                ->with(
                    'error',
                    $e->getMessage()
                );
        }
    }
}