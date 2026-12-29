<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class RestaurarRespaldo extends Command
{
    protected $signature = 'cm:restaurar-respaldo
        {archivo : Ruta del respaldo JSON}
        {--ejecutar : Realizar la restauración}';

    protected $description = 'Restaurar respaldo de Control Center en PostgreSQL';

    public function handle(): int
    {
        if (DB::getDriverName() !== 'pgsql') {
            $this->error('Solo se permite PostgreSQL.');
            return self::FAILURE;
        }

        $archivo = $this->argument('archivo');

        if (!is_file($archivo) || !is_readable($archivo)) {
            $this->error('No se puede leer el archivo.');
            return self::FAILURE;
        }

        try {
            $datos = json_decode(
                file_get_contents($archivo),
                true,
                512,
                JSON_THROW_ON_ERROR
            );
        } catch (Throwable $e) {
            $this->error('JSON inválido.');
            return self::FAILURE;
        }

        $tablas = [
            'sistemas' => 'sistemas',
            'escuelas' => 'escuelas',
            'planes' => 'plans',
            'licencias' => 'licencias',
            'activaciones' => 'activaciones',
            'ventas' => 'ventas',
            'codigos_licencia' => 'codigos_licencia',
        ];

        foreach ($tablas as $origen => $destino) {
            if (
                !isset($datos[$origen]) ||
                !is_array($datos[$origen])
            ) {
                $this->error("Falta la sección: {$origen}");
                return self::FAILURE;
            }

            if (!Schema::hasTable($destino)) {
                $this->error("No existe la tabla: {$destino}");
                return self::FAILURE;
            }

            if (DB::table($destino)->count() !== 0) {
                $this->error(
                    "La tabla {$destino} no está vacía. Operación cancelada."
                );

                return self::FAILURE;
            }
        }

        $sistemas = array_column($datos['sistemas'], null, 'id');
        $escuelas = array_column($datos['escuelas'], null, 'id');
        $licencias = array_column($datos['licencias'], null, 'id');

        foreach ($datos['planes'] as $plan) {
            if (!isset($sistemas[$plan['sistema_id'] ?? null])) {
                $this->error('Un plan tiene un sistema inválido.');
                return self::FAILURE;
            }
        }

        foreach ($datos['licencias'] as $licencia) {
            if (!isset($sistemas[$licencia['sistema_id'] ?? null])) {
                $this->error('Una licencia tiene un sistema inválido.');
                return self::FAILURE;
            }

            $escuela = $licencia['escuela_id'] ?? null;

            if ($escuela !== null && !isset($escuelas[$escuela])) {
                $this->error('Una licencia tiene una escuela inválida.');
                return self::FAILURE;
            }
        }

        foreach ($datos['activaciones'] as $activacion) {
            if (!isset($licencias[$activacion['licencia_id'] ?? null])) {
                $this->error('Una activación tiene una licencia inválida.');
                return self::FAILURE;
            }
        }

        foreach ($datos['ventas'] as $venta) {
            if (!isset($escuelas[$venta['escuela_id'] ?? null])) {
                $this->error('Una venta tiene una escuela inválida.');
                return self::FAILURE;
            }
        }

        foreach ($tablas as $origen => $destino) {
            $registros = $datos[$origen];

            $ids = array_column($registros, 'id');

            if (count($ids) !== count(array_unique($ids))) {
                $this->error("Identificadores duplicados en {$origen}");
                return self::FAILURE;
            }

            $columnas = Schema::getColumnListing($destino);

            foreach ($registros as $registro) {
                if (array_diff(array_keys($registro), $columnas)) {
                    $this->error(
                        "Columnas incompatibles en {$origen}"
                    );

                    return self::FAILURE;
                }
            }

            $this->line(
                "{$origen}: " . count($registros) . ' registros'
            );
        }

        if (!$this->option('ejecutar')) {
            $this->info('Validación inicial completada.');
            $this->warn('No se modificó la base de datos.');
            return self::SUCCESS;
        }

        if (!$this->confirm(
            '¿Restaurar estos registros en PostgreSQL?',
            false
        )) {
            return self::SUCCESS;
        }

        try {
            DB::transaction(function () use ($datos, $tablas) {

                foreach ($tablas as $origen => $destino) {
                    foreach ($datos[$origen] as $registro) {
                        DB::table($destino)->insert($registro);
                    }
                }

                foreach ($tablas as $origen => $destino) {
                    $esperado = count($datos[$origen]);
                    $actual = DB::table($destino)->count();

                    if ($esperado !== $actual) {
                        throw new \RuntimeException(
                            "Cantidad incorrecta en {$destino}"
                        );
                    }

                    if ($esperado > 0) {
                        DB::statement(
                            "SELECT setval(
                                pg_get_serial_sequence(?, 'id'),
                                (SELECT MAX(id) FROM \"{$destino}\")
                            )",
                            [$destino]
                        );
                    }
                }
            });

            $this->info('Restauración completada.');
            return self::SUCCESS;

        } catch (Throwable $e) {
            $this->error('Restauración cancelada por error.');
            $this->error($e->getMessage());

            return self::FAILURE;
        }
    }
}
