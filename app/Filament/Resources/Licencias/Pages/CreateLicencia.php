<?php

namespace App\Filament\Resources\Licencias\Pages;

use App\Filament\Resources\Licencias\LicenciaResource;
use App\Models\Plan;
use App\Models\Sistema;
use Filament\Resources\Pages\CreateRecord;

class CreateLicencia extends CreateRecord
{
    protected static string $resource = LicenciaResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $duracion = (int) ($data['duracion'] ?? 1);

        $plan = Plan::where('nombre', $data['plan'])
            ->where('sistema_id', $data['sistema_id'])
            ->firstOrFail();

        $sistema = Sistema::findOrFail($data['sistema_id']);

        $precio = match ($duracion) {
            1 => $plan->precio_1_mes,
            3 => $plan->precio_3_meses,
            6 => $plan->precio_6_meses,
            12 => $plan->precio_12_meses,
            default => 0,
        };

        $prefijoSistema = match ($sistema->id) {
            1 => 'SM',
            2 => 'CMC',
            default => 'SYS',
        };

        $codigoAleatorio = strtoupper(substr(md5(uniqid()), 0, 6));

        $data['codigo'] =
            $prefijoSistema .
            '-' .
            strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $plan->nombre), 0, 3)) .
            '-' .
            $duracion .
            'M-' .
            $codigoAleatorio;

        $data['limite_alumnos'] = $plan->limite;
        $data['precio'] = $precio;

        return $data;
    }
}
