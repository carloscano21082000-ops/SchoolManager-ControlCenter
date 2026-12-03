<?php

namespace App\Filament\Resources\Plans\Schemas;

use App\Models\Sistema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PlanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Select::make('sistema_id')
                    ->label('Sistema')
                    ->relationship('sistema', 'nombre')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('nombre')
                    ->label('Nombre del plan')
                    ->required(),

                Select::make('tipo')
                    ->label('Tipo')
                    ->options([
                        'alumnos' => 'Alumnos',
                        'equipos' => 'Equipos',
                    ])
                    ->required(),

                TextInput::make('limite')
                    ->label('Límite')
                    ->numeric()
                    ->required(),

                TextInput::make('precio_1_mes')
                    ->label('Precio 1 Mes')
                    ->numeric()
                    ->prefix('$')
                    ->required(),

                TextInput::make('precio_3_meses')
                    ->label('Precio 3 Meses')
                    ->numeric()
                    ->prefix('$')
                    ->required(),

                TextInput::make('precio_6_meses')
                    ->label('Precio 6 Meses')
                    ->numeric()
                    ->prefix('$')
                    ->required(),

                TextInput::make('precio_12_meses')
                    ->label('Precio 12 Meses')
                    ->numeric()
                    ->prefix('$')
                    ->required(),

                Toggle::make('activo')
                    ->label('Activo')
                    ->default(true),

            ]);
    }
}
