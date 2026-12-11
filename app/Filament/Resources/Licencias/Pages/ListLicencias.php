<?php

namespace App\Filament\Resources\Licencias\Pages;

use App\Filament\Resources\Licencias\LicenciaResource;
use App\Models\Licencia;
use App\Models\Sistema;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Forms\Components\FileUpload;
use Illuminate\Support\Facades\Storage;
use App\Models\Activacion;
use App\Models\Venta;
use Illuminate\Support\Facades\DB;

class ListLicencias extends ListRecords
{
    protected static string $resource = LicenciaResource::class;

    protected function getHeaderActions(): array
    {
        return [

Action::make('exportarRespaldo')
    ->label('💾 Exportar')
    ->icon('heroicon-o-arrow-down-tray')
    ->color('info')
    ->url(url('/backup/exportar')),

Action::make('importarRespaldo')

    ->label('📥 Importar')

    ->icon('heroicon-o-arrow-up-tray')

    ->color('warning')

    ->form([

        FileUpload::make('archivo')

    ->label('Archivo de respaldo')

    ->required(),

    ])

  ->action(function (array $data) {

    try {

        $ruta = storage_path('app/private/' . $data['archivo']);

        if (! file_exists($ruta)) {

            Notification::make()
                ->title('No se encontró el archivo.')
                ->danger()
                ->send();

            return;
        }

        $contenido = file_get_contents($ruta);

        $datos = json_decode($contenido, true);

        if (! $datos) {

            Notification::make()
                ->title('JSON inválido.')
                ->danger()
                ->send();

            return;
        }

        DB::beginTransaction();

Activacion::query()->delete();
Venta::query()->delete();
Licencia::query()->delete();

$mapaLicencias = [];

/*
|--------------------------------------------------------------------------
| Restaurar licencias
|--------------------------------------------------------------------------
*/

foreach ($datos['licencias'] ?? [] as $item) {

    $idViejo = $item['id'] ?? null;

    $licenciaNueva = Licencia::create([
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
        'estatus' => $item['estatus'] ?? Licencia::DISPONIBLE,
        'fecha_venta' => $item['fecha_venta'] ?? null,
        'observaciones' => $item['observaciones'] ?? null,
    ]);

    if ($idViejo) {

        $mapaLicencias[$idViejo] =
            $licenciaNueva->id;
    }
}

/*
|--------------------------------------------------------------------------
| Restaurar activaciones
|--------------------------------------------------------------------------
*/

foreach ($datos['activaciones'] ?? [] as $item) {

    $idLicenciaViejo =
        $item['licencia_id'] ?? null;

    if (
        !$idLicenciaViejo ||
        !isset($mapaLicencias[$idLicenciaViejo])
    ) {
        continue;
    }

    Activacion::create([
        'licencia_id' =>
            $mapaLicencias[$idLicenciaViejo],

        'equipo_id' =>
            $item['equipo_id'] ?? null,

        'hostname' =>
            $item['hostname'] ?? null,

        'ip' =>
            $item['ip'] ?? null,

        'ultima_conexion' =>
            $item['ultima_conexion'] ?? now(),
    ]);
}

foreach ($datos['ventas'] ?? [] as $item) {

    Venta::create($item);
}

DB::commit();

Notification::make()
    ->title(
        '✅ Respaldo restaurado correctamente'
    )
    ->success()
    ->send();

    } catch (\Throwable $e) {

    DB::rollBack();

    Notification::make()
        ->title($e->getMessage())
        ->danger()
        ->send();
}

}),

/*
|--------------------------------------------------------------------------
| IMPORTADOR / RECONSTRUCTOR DE INVENTARIO
|--------------------------------------------------------------------------
|
| Esta acción fue creada para cargar el inventario inicial de licencias
| en producción (Render) cuando el sistema sólo contiene la licencia
| DEMO-SM-2027.
|
| IMPORTANTE:
|
| - NO ejecutar si ya existen licencias reales.
| - Se utiliza únicamente para reconstruir inventario después de una
|   instalación limpia o una pérdida de base de datos.
| - Actualmente genera:
|
|      100 licencias SchoolManager
|      100 licencias C&M Comercial
|
| - Debe ejecutarse UNA sola vez.
|
| Protección actual:
| Si existe más de una licencia en la tabla, el proceso se cancela
| automáticamente para evitar duplicados.
|
| Historial:
|
| Creado el 09/12/2026 para importar el inventario inicial
| de 200 licencias en Render (plan gratuito sin acceso Shell).
|
| Mantener como herramienta de recuperación.
|
*/
Action::make('reconstruirInventario')
->label('🔧 Reconstruir Inventario Inicial')
                ->color('success')
                ->requiresConfirmation()

                ->action(function () {

                    if (Licencia::count() > 1) {

                        Notification::make()
                            ->title('El inventario ya fue importado.')
                            ->danger()
                            ->send();

                        return;
                    }

                    $school = Sistema::where(
                        'codigo',
                        'SCHOOLMANAGER'
                    )->first();

                    $comercial = Sistema::where(
                        'codigo',
                        'CMCOMERCIAL'
                    )->first();

                    if (!$school || !$comercial) {

                        Notification::make()
                            ->title('No existen los sistemas.')
                            ->danger()
                            ->send();

                        return;
                    }

                    $crear = function (
                        $cantidad,
                        $sistemaId,
                        $prefijo,
                        $plan,
                        $meses,
                        $alumnos,
                        $dispositivos,
                        $precio
                    ) {

                        for ($i = 1; $i <= $cantidad; $i++) {

                            Licencia::create([

                                'escuela_id' => null,

                                'sistema_id' => $sistemaId,

                                'codigo' =>
                                    $prefijo .
                                    '-' .
                                    str_pad($meses, 2, '0', STR_PAD_LEFT) .
                                    'M-' .
                                    strtoupper(
                                        substr(
                                            md5(
                                                uniqid('', true)
                                            ),
                                            0,
                                            10
                                        )
                                    ),

                                'plan' => $plan,

                                'duracion_meses' => $meses,

                                'limite_alumnos' => $alumnos,

                                'cantidad_dispositivos' => $dispositivos,

                                'fecha_inicio' => null,

                                'fecha_vencimiento' => null,

                                'fecha_venta' => null,

                                'precio' => $precio,

                                'estatus' => Licencia::DISPONIBLE,

                                'observaciones' => 'Inventario inicial',
                            ]);
                        }
                    };

                    /*
                    |--------------------------------------------------------------------------
                    | SCHOOLMANAGER
                    |--------------------------------------------------------------------------
                    */

                    $crear(
                        10,
                        $school->id,
                        'SM',
                        'Empresarial',
                        12,
                        500,
                        null,
                        5900
                    );

                    $crear(
                        15,
                        $school->id,
                        'SM',
                        'Profesional',
                        6,
                        300,
                        null,
                        2300
                    );

                    $crear(
                        20,
                        $school->id,
                        'SM',
                        'Básico',
                        3,
                        100,
                        null,
                        700
                    );

                    $crear(
                        55,
                        $school->id,
                        'SM',
                        'Básico',
                        1,
                        100,
                        null,
                        250
                    );

                    /*
                    |--------------------------------------------------------------------------
                    | C&M COMERCIAL
                    |--------------------------------------------------------------------------
                    */

                    $crear(
                        10,
                        $comercial->id,
                        'CMC',
                        '1 Laptop',
                        12,
                        null,
                        1,
                        2760
                    );

                    $crear(
                        15,
                        $comercial->id,
                        'CMC',
                        '2 Laptops',
                        6,
                        null,
                        2,
                        2430
                    );

                    $crear(
                        20,
                        $comercial->id,
                        'CMC',
                        '3 Laptops',
                        3,
                        null,
                        3,
                        1794
                    );

                    $crear(
                        55,
                        $comercial->id,
                        'CMC',
                        '1 Laptop',
                        1,
                        null,
                        1,
                        250
                    );

                    Notification::make()
                        ->title('Inventario importado correctamente')
                        ->success()
                        ->send();
                }),

            CreateAction::make(),
        ];
    }
}