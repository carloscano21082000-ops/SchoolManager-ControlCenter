<?php

namespace App\Filament\Resources\Escuelas\Pages;

use App\Filament\Resources\Escuelas\EscuelaResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewEscuela extends ViewRecord
{
    protected static string $resource = EscuelaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
