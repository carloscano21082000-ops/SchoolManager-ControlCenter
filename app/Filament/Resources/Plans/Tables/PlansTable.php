<?php

namespace App\Filament\Resources\Plans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PlansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('sistema.nombre')
                    ->label('Sistema')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('nombre')
                    ->label('Plan')
                    ->searchable(),

                TextColumn::make('tipo')
                    ->label('Tipo')
                    ->badge(),

                TextColumn::make('limite')
                    ->label('Límite'),

                TextColumn::make('precio_1_mes')
                    ->label('1 Mes')
                    ->money('MXN'),

                TextColumn::make('precio_3_meses')
                    ->label('3 Meses')
                    ->money('MXN'),

                TextColumn::make('precio_6_meses')
                    ->label('6 Meses')
                    ->money('MXN'),

                TextColumn::make('precio_12_meses')
                    ->label('12 Meses')
                    ->money('MXN'),

                IconColumn::make('activo')
                    ->label('Activo')
                    ->boolean(),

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
