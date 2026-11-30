<?php

namespace App\Filament\Resources\CodigoLicencias\Pages;

use App\Filament\Resources\CodigoLicencias\CodigoLicenciaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCodigoLicencias extends ListRecords
{
    protected static string $resource = CodigoLicenciaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
