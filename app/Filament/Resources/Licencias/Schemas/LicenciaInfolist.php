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

                TextEntry::make('escuela.nombre')
                    ->label('Cliente'),

                TextEntry::make('sistema.nombre')
                    ->label('Sistema'),

                TextEntry::make('codigo')
                    ->label('Código')
                    ->placeholder('-'),

                TextEntry::make('plan')
                    ->label('Plan'),

                TextEntry::make('limite_alumnos')
                    ->label('Límite'),

                TextEntry::make('fecha_inicio')
                    ->label('Fecha inicio')
                    ->date(),

                TextEntry::make('fecha_vencimiento')
                    ->label('Fecha vencimiento')
                    ->date(),

                TextEntry::make('precio')
                    ->label('Precio')
                    ->money('MXN'),

                TextEntry::make('estatus')
                    ->label('Estatus'),

                TextEntry::make('observaciones')
                    ->placeholder('-')
                    ->columnSpanFull(),

                TextEntry::make('created_at')
                    ->label('Creado')
                    ->dateTime(),

                TextEntry::make('updated_at')
                    ->label('Actualizado')
                    ->dateTime(),
            ]);
    }
}
