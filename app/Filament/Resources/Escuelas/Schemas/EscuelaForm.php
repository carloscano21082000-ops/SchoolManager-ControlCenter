<?php

namespace App\Filament\Resources\Escuelas\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class EscuelaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombre')
                    ->required(),
                TextInput::make('director'),
                TextInput::make('telefono')
                    ->tel(),
                TextInput::make('correo'),
                TextInput::make('ciudad'),
                TextInput::make('estado'),
                Textarea::make('direccion')
                    ->columnSpanFull(),
                TextInput::make('estatus')
                    ->required()
                    ->default('activa'),
            ]);
    }
}
