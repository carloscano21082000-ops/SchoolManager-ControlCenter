<?php

namespace App\Filament\Resources\Activacions\Pages;

use App\Filament\Resources\Activacions\ActivacionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListActivacions extends ListRecords
{
    protected static string $resource = ActivacionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
