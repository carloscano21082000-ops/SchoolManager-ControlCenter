<?php

namespace App\Filament\Resources\Activacions\Pages;

use App\Filament\Resources\Activacions\ActivacionResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditActivacion extends EditRecord
{
    protected static string $resource = ActivacionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
