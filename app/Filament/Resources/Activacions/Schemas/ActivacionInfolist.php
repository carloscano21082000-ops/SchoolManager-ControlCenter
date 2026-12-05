<?php

namespace App\Filament\Resources\Activacions\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ActivacionInfolist
{
    public static function configure(
        Schema $schema
    ): Schema {

        return $schema
            ->components([

                TextEntry::make(
                    'licencia.codigo'
                )
                    ->label('Licencia'),

                TextEntry::make(
                    'licencia.escuela.nombre'
                )
                    ->label('Escuela'),

                TextEntry::make(
                    'licencia.sistema.nombre'
                )
                    ->label('Sistema'),

                TextEntry::make('equipo_id')
                    ->label('Equipo'),

                TextEntry::make('hostname')
                    ->label('Hostname'),

                TextEntry::make('ip')
                    ->label('IP'),

                TextEntry::make(
                    'ultima_conexion'
                )
                    ->label('Última conexión')
                    ->dateTime(),

            ]);
    }
}
