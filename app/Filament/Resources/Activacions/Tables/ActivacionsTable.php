<?php

namespace App\Filament\Resources\Activacions\Tables;

use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ActivacionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('licencia.codigo')
                    ->label('Licencia')
                    ->searchable(),

                TextColumn::make('licencia.escuela.nombre')
                    ->label('Escuela')
                    ->searchable(),

                TextColumn::make('licencia.sistema.nombre')
                    ->label('Sistema')
                    ->badge()
                    ->color('success'),

                TextColumn::make('equipo_id')
                    ->label('Equipo')
                    ->searchable(),

                TextColumn::make('hostname')
                    ->label('Hostname')
                    ->searchable(),

                TextColumn::make('ip')
                    ->label('IP')
                    ->searchable(),

                TextColumn::make('ultima_conexion')
                    ->label('Última conexión')
                    ->dateTime()
                    ->sortable(),

            ])

            ->defaultSort(
                'ultima_conexion',
                'desc'
            )

            ->filters([
                //
            ])

            ->recordActions([
                ViewAction::make(),
            ])

            ->toolbarActions([
                //
            ]);
    }
}
