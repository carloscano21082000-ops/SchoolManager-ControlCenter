<?php

namespace App\Filament\Resources\CodigoLicencias\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CodigoLicenciasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('codigo')
                    ->label('Código')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Código copiado')
                    ->copyMessageDuration(1500),

                TextColumn::make('plan')
                    ->label('Plan')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Basico' => 'success',
                        'Profesional' => 'info',
                        'Empresarial' => 'warning',
                        'Ilimitado' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('limite_alumnos')
                    ->label('Alumnos')
                    ->formatStateUsing(
                        fn ($state) =>
                        $state >= 999999
                            ? '♾ Ilimitado'
                            : number_format($state)
                    ),

                TextColumn::make('duracion_meses')
                    ->label('Duración')
                    ->formatStateUsing(
                        fn ($state) =>
                        $state . ' Meses'
                    )
                    ->sortable(),

                TextColumn::make('precio')
                    ->label('Precio')
                    ->money('MXN')
                    ->sortable(),

                TextColumn::make('cliente')
                    ->label('Cliente')
                    ->searchable(),

                TextColumn::make('telefono')
                    ->label('Teléfono'),

                IconColumn::make('usado')
                    ->label('Usado')
                    ->boolean(),

                TextColumn::make('fecha_venta')
                    ->label('Venta')
                    ->date('d/m/Y'),

                TextColumn::make('created_at')
                    ->label('Creado')
                    ->dateTime('d/m/Y H:i')
                    ->toggleable(isToggledHiddenByDefault: true),

            ])

            ->filters([

                //

            ])

            ->recordActions([

                EditAction::make(),

            ])

            ->toolbarActions([

                BulkActionGroup::make([

                    DeleteBulkAction::make(),

                ]),

            ]);
    }
}