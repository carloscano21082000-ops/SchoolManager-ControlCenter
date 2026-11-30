<?php

namespace App\Filament\Resources\Ventas\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class VentaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Select::make('escuela_id')
                    ->label('Escuela')
                    ->relationship('escuela', 'nombre')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('concepto')
                    ->required(),

                TextInput::make('monto')
                    ->required()
                    ->numeric(),

                TextInput::make('costo_instalacion')
                    ->required()
                    ->numeric()
                    ->default(0),

                TextInput::make('total')
                    ->required()
                    ->numeric(),

                TextInput::make('metodo_pago'),

                DatePicker::make('fecha_pago')
                    ->required(),

                TextInput::make('estatus')
                    ->required()
                    ->default('pagado'),

                Textarea::make('observaciones')
                    ->columnSpanFull(),
            ]);
    }
}
