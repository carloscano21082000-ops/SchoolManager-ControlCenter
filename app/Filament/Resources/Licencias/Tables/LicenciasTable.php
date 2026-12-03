<?php

namespace App\Filament\Resources\Licencias\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class LicenciasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('escuela.nombre')
                    ->label('Cliente')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('sistema.nombre')
                    ->label('Sistema')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('plan')
                    ->label('Plan')
                    ->badge()
                    ->searchable(),

                TextColumn::make('limite_alumnos')
                    ->label('Límite')
                    ->sortable(),

                TextColumn::make('fecha_inicio')
                    ->label('Inicio')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('fecha_vencimiento')
                    ->label('Vencimiento')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('precio')
                    ->label('Precio')
                    ->money('MXN')
                    ->sortable(),

                TextColumn::make('estatus')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'activa' => 'success',
                        'vencida' => 'danger',
                        'pendiente' => 'warning',
                        default => 'gray',
                    }),

                TextColumn::make('dias_restantes')
                    ->label('Días restantes')
                    ->state(function ($record) {

                        $dias = now()->startOfDay()->diffInDays(
                            \Carbon\Carbon::parse($record->fecha_vencimiento)->startOfDay(),
                            false
                        );

                        if ($dias < 0) {
                            return abs($dias) . ' días vencida';
                        }

                        return $dias . ' días';
                    })
                    ->badge()
                    ->color(function ($record) {

                        $dias = now()->startOfDay()->diffInDays(
                            \Carbon\Carbon::parse($record->fecha_vencimiento)->startOfDay(),
                            false
                        );

                        if ($dias < 0) {
                            return 'danger';
                        }

                        if ($dias <= 30) {
                            return 'warning';
                        }

                        return 'success';
                    }),

                TextColumn::make('estado_renovacion')
                    ->label('Renovación')
                    ->badge()
                    ->state(function ($record) {

                        $dias = now()->startOfDay()->diffInDays(
                            \Carbon\Carbon::parse($record->fecha_vencimiento)->startOfDay(),
                            false
                        );

                        if ($dias < 0) {
                            return '🔴 Vencida';
                        }

                        if ($dias <= 15) {
                            return '🚨 Urgente';
                        }

                        if ($dias <= 30) {
                            return '🟡 Próxima';
                        }

                        return '🟢 Vigente';
                    })
                    ->color(function ($record) {

                        $dias = now()->startOfDay()->diffInDays(
                            \Carbon\Carbon::parse($record->fecha_vencimiento)->startOfDay(),
                            false
                        );

                        if ($dias < 0) {
                            return 'danger';
                        }

                        if ($dias <= 15) {
                            return 'danger';
                        }

                        if ($dias <= 30) {
                            return 'warning';
                        }

                        return 'success';
                    }),

            ])

            ->filters([

                Filter::make('vigentes')
                    ->label('🟢 Vigentes')
                    ->query(fn (Builder $query) =>
                        $query->whereDate(
                            'fecha_vencimiento',
                            '>',
                            now()->addDays(30)
                        )
                    ),

                Filter::make('proximas')
                    ->label('🟡 Próximas')
                    ->query(fn (Builder $query) =>
                        $query->whereDate(
                            'fecha_vencimiento',
                            '<=',
                            now()->addDays(30)
                        )->whereDate(
                            'fecha_vencimiento',
                            '>',
                            now()->addDays(15)
                        )
                    ),

                Filter::make('urgentes')
                    ->label('🚨 Urgentes')
                    ->query(fn (Builder $query) =>
                        $query->whereDate(
                            'fecha_vencimiento',
                            '<=',
                            now()->addDays(15)
                        )->whereDate(
                            'fecha_vencimiento',
                            '>=',
                            now()
                        )
                    ),

                Filter::make('vencidas')
                    ->label('🔴 Vencidas')
                    ->query(fn (Builder $query) =>
                        $query->whereDate(
                            'fecha_vencimiento',
                            '<',
                            now()
                        )
                    ),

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
