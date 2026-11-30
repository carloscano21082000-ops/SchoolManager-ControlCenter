<?php

namespace App\Filament\Resources\Licencias\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class LicenciaInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('escuela_id')
                    ->numeric(),
                TextEntry::make('codigo')
                    ->placeholder('-'),
                TextEntry::make('plan'),
                TextEntry::make('limite_alumnos')
                    ->numeric(),
                TextEntry::make('fecha_inicio')
                    ->date(),
                TextEntry::make('fecha_vencimiento')
                    ->date(),
                TextEntry::make('precio')
                    ->numeric(),
                TextEntry::make('estatus'),
                TextEntry::make('observaciones')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
