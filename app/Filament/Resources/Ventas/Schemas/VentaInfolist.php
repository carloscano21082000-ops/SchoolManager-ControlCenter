<?php

namespace App\Filament\Resources\Ventas\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class VentaInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('escuela_id')
                    ->numeric(),
                TextEntry::make('concepto'),
                TextEntry::make('monto')
                    ->numeric(),
                TextEntry::make('costo_instalacion')
                    ->numeric(),
                TextEntry::make('total')
                    ->numeric(),
                TextEntry::make('metodo_pago')
                    ->placeholder('-'),
                TextEntry::make('fecha_pago')
                    ->date(),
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
