<?php

namespace App\Filament\Resources\CodigoLicencias\Pages;

use App\Filament\Resources\CodigoLicencias\CodigoLicenciaResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCodigoLicencia extends CreateRecord
{
    protected static string $resource = CodigoLicenciaResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $plan = $data['plan'];
        $meses = (int) $data['duracion_meses'];

        $planes = [

            'Basico' => [
                'limite' => 100,
                'prefijo' => 'BAS',
                'precios' => [
                    1 => 250,
                    3 => 700,
                    6 => 1300,
                    12 => 2400,
                ],
            ],

            'Profesional' => [
                'limite' => 300,
                'prefijo' => 'PRO',
                'precios' => [
                    1 => 450,
                    3 => 1250,
                    6 => 2300,
                    12 => 4200,
                ],
            ],

            'Empresarial' => [
                'limite' => 500,
                'prefijo' => 'EMP',
                'precios' => [
                    1 => 650,
                    3 => 1850,
                    6 => 3350,
                    12 => 5900,
                ],
            ],

            'Ilimitado' => [
                'limite' => 999999,
                'prefijo' => 'ILI',
                'precios' => [
                    1 => 1000,
                    3 => 2800,
                    6 => 5200,
                    12 => 9600,
                ],
            ],

        ];

        $config = $planes[$plan];

        $codigoAleatorio = strtoupper(substr(md5(uniqid()), 0, 6));

        $data['codigo'] =
            'SM-' .
            $config['prefijo'] .
            '-' .
            $meses .
            'M-' .
            $codigoAleatorio;

        $data['limite_alumnos'] = $config['limite'];

        $data['dias'] = $meses * 30;

        $data['precio'] = $config['precios'][$meses];
 
        $data['usado'] = false;

        return $data;
    }

protected function getRedirectUrl(): string
{
    return $this->getResource()::getUrl('index');
}

}