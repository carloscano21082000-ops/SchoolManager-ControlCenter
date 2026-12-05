<?php

namespace App\Filament\Resources\Activacions\Pages;

use App\Filament\Resources\Activacions\ActivacionResource;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;

class ViewActivacion extends ViewRecord
{
    protected static string $resource = ActivacionResource::class;

    protected function getHeaderActions(): array
    {
        return [

            Action::make('liberarEquipo')
                ->label('Liberar equipo')
                ->icon('heroicon-o-lock-open')
                ->color('danger')

                ->requiresConfirmation()

                ->modalHeading('Liberar equipo')

                ->modalDescription(
                    'La licencia podrá activarse nuevamente en otra computadora.'
                )

                ->action(function () {

                    $this->record->delete();

                    Notification::make()
                        ->title('Equipo liberado correctamente')
                        ->success()
                        ->send();

                    return redirect(
                        ActivacionResource::getUrl()
                    );
                }),

        ];
    }
}
