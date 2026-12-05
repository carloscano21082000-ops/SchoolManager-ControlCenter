<?php

namespace App\Filament\Resources\Activacions\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ActivacionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('licencia_id')
                    ->required()
                    ->numeric(),
                TextInput::make('equipo_id')
                    ->required(),
                TextInput::make('hostname'),
                TextInput::make('ip'),
                DateTimePicker::make('ultima_conexion'),
            ]);
    }
}
