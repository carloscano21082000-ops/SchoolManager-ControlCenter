<?php

namespace App\Filament\Resources\Licencias\Schemas;

use App\Models\Plan;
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
                    ->label('Cliente')
                    ->relationship('escuela', 'nombre')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('sistema_id')
                    ->label('Sistema')
                    ->relationship('sistema', 'nombre')
                    ->searchable()
                    ->preload()
                    ->live()
                    ->required(),

                TextInput::make('codigo')
                    ->label('Código'),

                Select::make('plan')
                    ->label('Plan')
                    ->options(function (callable $get) {

                        $sistemaId = $get('sistema_id');

                        if (!$sistemaId) {
                            return [];
                        }

                        return Plan::query()
                            ->where('sistema_id', $sistemaId)
                            ->where('activo', true)
                            ->orderBy('nombre')
                            ->pluck('nombre', 'nombre')
                            ->toArray();
                    })
                    ->live()
                    ->required()
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {

                        $sistemaId = $get('sistema_id');

                        if (!$sistemaId || !$state) {
                            return;
                        }

                        $plan = Plan::where('nombre', $state)
                            ->where('sistema_id', $sistemaId)
                            ->first();

                        if (!$plan) {
                            return;
                        }

                        $set('limite_alumnos', $plan->limite);
                    }),

                Select::make('duracion')
                    ->label('Duración')
                    ->options([
                        1 => '1 Mes',
                        3 => '3 Meses',
                        6 => '6 Meses',
                        12 => '12 Meses',
                    ])
                    ->live()
                    ->afterStateUpdated(function ($duracion, callable $set, callable $get) {

                        $sistemaId = $get('sistema_id');
                        $nombrePlan = $get('plan');

                        if (!$sistemaId || !$nombrePlan) {
                            return;
                        }

                        $plan = Plan::where('nombre', $nombrePlan)
                            ->where('sistema_id', $sistemaId)
                            ->first();

                        if (!$plan) {
                            return;
                        }

                        $precio = match ((int) $duracion) {
                            1 => $plan->precio_1_mes,
                            3 => $plan->precio_3_meses,
                            6 => $plan->precio_6_meses,
                            12 => $plan->precio_12_meses,
                            default => 0,
                        };

                        $set('precio', $precio);
                    }),

                TextInput::make('limite_alumnos')
                    ->label('Límite')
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
                    ->default('activa')
                    ->required(),

                Textarea::make('observaciones')
                    ->columnSpanFull(),
            ]);
    }
}
