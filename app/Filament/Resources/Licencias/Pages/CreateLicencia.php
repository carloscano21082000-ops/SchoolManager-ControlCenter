<?php

namespace App\Filament\Resources\Licencias\Pages;

use App\Filament\Resources\Licencias\LicenciaResource;
use App\Models\Licencia;
use App\Models\Plan;
use App\Models\Sistema;
use Filament\Resources\Pages\CreateRecord;

class CreateLicencia extends CreateRecord
{
    protected static string $resource = LicenciaResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $duracion = (int) ($data['duracion_meses'] ?? 1);

        $plan = Plan::where('nombre', $data['plan'])
            ->where('sistema_id', $data['sistema_id'])
            ->first();

        if ($plan) {

            $data['precio'] = match ($duracion) {
                1 => $plan->precio_1_mes,
                3 => $plan->precio_3_meses,
                6 => $plan->precio_6_meses,
                12 => $plan->precio_12_meses,
                default => 0,
            };

            if ($plan->tipo === 'alumnos') {

                $data['limite_alumnos'] = $plan->limite;

                $data['cantidad_dispositivos'] = null;

            } else {

                $data['cantidad_dispositivos'] = $plan->limite;

                $data['limite_alumnos'] = null;
            }
        }

        $sistema = Sistema::find($data['sistema_id']);

        $prefijo = match ($sistema?->codigo) {
            'SCHOOLMANAGER' => 'SM',
            'CMCOMERCIAL' => 'CMC',
            default => 'SYS',
        };

        $data['codigo'] =
            $prefijo .
            '-' .
            str_pad($duracion, 2, '0', STR_PAD_LEFT) .
            'M-' .
            strtoupper(substr(md5(uniqid('', true)), 0, 10));

        $data['estatus'] = Licencia::DISPONIBLE;

        $data['fecha_venta'] = null;

        $data['fecha_inicio'] = null;

        $data['fecha_vencimiento'] = null;

        return $data;
    }
}