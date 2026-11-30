<?php

namespace App\Filament\Resources\Licencias\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class LicenciaForm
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

                TextInput::make('codigo')
                    ->label('Código'),

                Select::make('plan')
                    ->label('Plan')
                    ->options([
                        'Prueba'       => '🧪 Prueba (50 alumnos)',
                        'Basico'       => '🏫 Básico (100 alumnos)',
                        'Profesional'  => '👥 Profesional (300 alumnos)',
                        'Empresarial'  => '🏛 Empresarial (500 alumnos)',
                        'Ilimitado'    => '♾ Ilimitado',
                    ])
                    ->live()
                    ->required()
                    ->afterStateUpdated(function ($state, callable $set) {

                        match ($state) {

                            'Prueba' => [
                                $set('limite_alumnos', 50),
                                $set('precio', 0),
                            ],

                            'Basico' => [
                                $set('limite_alumnos', 100),
                                $set('precio', 2400),
                            ],

                            'Profesional' => [
                                $set('limite_alumnos', 300),
                                $set('precio', 4200),
                            ],

                            'Empresarial' => [
                                $set('limite_alumnos', 500),
                                $set('precio', 5900),
                            ],

                            'Ilimitado' => [
                                $set('limite_alumnos', 999999),
                                $set('precio', 9600),
                            ],

                            default => null,
                        };
                    }),

                Select::make('duracion')
                    ->label('Duración')
                    ->options([
                        '1'  => '1 Mes',
                        '3'  => '3 Meses',
                        '6'  => '6 Meses',
                        '12' => '12 Meses',
                    ])
                    ->live()
                    ->afterStateUpdated(function ($duracion, callable $set, callable $get) {

                        $plan = $get('plan');

                        $precios = [

                            'Basico' => [
                                1 => 250,
                                3 => 700,
                                6 => 1300,
                                12 => 2400,
                            ],

                            'Profesional' => [
                                1 => 450,
                                3 => 1250,
                                6 => 2300,
                                12 => 4200,
                            ],

                            'Empresarial' => [
                                1 => 650,
                                3 => 1850,
                                6 => 3400,
                                12 => 5900,
                            ],

                            'Ilimitado' => [
                                1 => 800,
                                3 => 2400,
                                6 => 4800,
                                12 => 9600,
                            ],
                        ];

                        if (
                            isset($precios[$plan]) &&
                            isset($precios[$plan][(int) $duracion])
                        ) {
                            $set(
                                'precio',
                                $precios[$plan][(int) $duracion]
                            );
                        }
                    }),

                TextInput::make('limite_alumnos')
                    ->label('Límite de alumnos')
                    ->numeric()
                    ->readOnly(),

                DatePicker::make('fecha_inicio')
                    ->required(),

                DatePicker::make('fecha_vencimiento')
                    ->required(),

                TextInput::make('precio')
                    ->label('Precio')
                    ->numeric()
                    ->prefix('$')
                    ->readOnly(),

                TextInput::make('estatus')
                    ->required()
                    ->default('activa'),

                Textarea::make('observaciones')
                    ->columnSpanFull(),

            ]);
    }
}