<?php

namespace App\Filament\Resources\CodigoLicencias\Pages;

use App\Filament\Resources\CodigoLicencias\CodigoLicenciaResource;
use App\Models\Plan;
use App\Models\Sistema;
use Filament\Resources\Pages\CreateRecord;

class CreateCodigoLicencia extends CreateRecord
{
    protected static string $resource = CodigoLicenciaResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $meses = (int) $data['duracion_meses'];

        $plan = Plan::where('nombre', $data['plan'])
            ->where('sistema_id', $data['sistema_id'])
            ->firstOrFail();

        $sistema = Sistema::findOrFail($data['sistema_id']);

        $precio = match ($meses) {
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
            $meses .
            'M-' .
            $codigoAleatorio;

        $data['limite_alumnos'] = $plan->limite;

        $data['dias'] = $meses * 30;

        $data['precio'] = $precio;

        $data['usado'] = false;

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
