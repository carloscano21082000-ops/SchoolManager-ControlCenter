<?php

namespace App\Filament\Resources\CodigoLicencias\Schemas;

use App\Models\Sistema;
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
                    ->required()
                    ->searchable()
                    ->preload(),

                Select::make('plan')
                    ->label('Plan')
                    ->options([
                        'Basico' => '🏫 Básico (100 alumnos)',
                        'Profesional' => '👥 Profesional (300 alumnos)',
                        'Empresarial' => '🏛 Empresarial (500 alumnos)',
                        'Ilimitado' => '♾ Ilimitado',
                    ])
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
