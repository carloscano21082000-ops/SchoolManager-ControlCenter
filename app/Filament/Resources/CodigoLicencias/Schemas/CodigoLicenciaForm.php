<?php

namespace App\Filament\Resources\CodigoLicencias\Schemas;

use App\Models\Plan;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CodigoLicenciaForm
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
                    ->live()
                    ->required(),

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
                    ->searchable()
                    ->required(),

                Select::make('duracion_meses')
                    ->label('Duración')
                    ->options([
                        1 => '1 Mes',
                        3 => '3 Meses',
                        6 => '6 Meses',
                        12 => '12 Meses',
                    ])
                    ->required(),

                TextInput::make('cliente')
                    ->label('Cliente')
                    ->required(),

                TextInput::make('telefono')
                    ->label('Teléfono'),

                DatePicker::make('fecha_venta')
                    ->label('Fecha de venta')
                    ->default(now())
                    ->required(),
            ]);
    }
}
