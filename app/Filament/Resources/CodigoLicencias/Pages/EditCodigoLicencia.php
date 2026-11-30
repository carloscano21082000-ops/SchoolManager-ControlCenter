<?php

namespace App\Filament\Resources\CodigoLicencias\Pages;

use App\Filament\Resources\CodigoLicencias\CodigoLicenciaResource;
use Filament\Resources\Pages\EditRecord;

class EditCodigoLicencia extends EditRecord
{
    protected static string $resource = CodigoLicenciaResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
