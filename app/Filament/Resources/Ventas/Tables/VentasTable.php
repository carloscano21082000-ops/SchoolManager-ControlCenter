<?php

namespace App\Filament\Resources\Ventas\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VentasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('escuela.nombre')
                    ->label('Escuela')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('concepto')
                    ->label('Concepto')
                    ->badge()
                    ->color('info')
                    ->searchable(),

                TextColumn::make('monto')
                    ->label('Monto')
                    ->money('MXN')
                    ->sortable(),

                TextColumn::make('costo_instalacion')
                    ->label('Instalación')
                    ->money('MXN')
                    ->sortable(),

                TextColumn::make('total')
                    ->label('Total')
                    ->money('MXN')
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('metodo_pago')
                    ->label('Pago')
                    ->badge()
                    ->color('success'),

                TextColumn::make('fecha_pago')
                    ->label('Fecha')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('estatus')
                    ->badge()
                    ->colors([
                        'success' => 'pagado',
                        'warning' => 'pendiente',
                        'danger' => 'cancelado',
                    ]),
            ])

            ->filters([
                //
            ])

            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}