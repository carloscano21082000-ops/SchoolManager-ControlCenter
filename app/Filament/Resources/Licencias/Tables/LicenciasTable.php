<?php

namespace App\Filament\Resources\Licencias\Tables;

use Carbon\Carbon;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Licencia;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

class LicenciasTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->defaultSort('id', 'desc')

            ->columns([

                TextColumn::make('codigo')
                    ->label('Código')
                    ->searchable()
                    ->copyable(),

                TextColumn::make('escuela.nombre')
                    ->label('Cliente')
                    ->placeholder('Sin asignar')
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

                TextColumn::make('duracion_meses')
                    ->label('Duración')
                    ->suffix(' mes(es)')
                    ->sortable(),

                TextColumn::make('limite_alumnos')
                    ->label('Alumnos')
                    ->placeholder('-')
                    ->sortable(),

                TextColumn::make('cantidad_dispositivos')
                    ->label('Dispositivos')
                    ->placeholder('-')
                    ->sortable(),

                TextColumn::make('precio')
                    ->label('Precio')
                    ->money('MXN')
                    ->sortable(),

                TextColumn::make('fecha_venta')
                    ->label('Venta')
                    ->date('d/m/Y')
                    ->placeholder('-')
                    ->sortable(),

                TextColumn::make('fecha_inicio')
                    ->label('Activación')
                    ->date('d/m/Y')
                    ->placeholder('-')
                    ->sortable(),

                TextColumn::make('fecha_vencimiento')
                    ->label('Vencimiento')
                    ->date('d/m/Y')
                    ->placeholder('-')
                    ->sortable(),

                TextColumn::make('estatus')
                    ->label('Estado')
                    ->badge()
                    ->sortable()
                    ->color(
                        fn (string $state): string => match ($state) {

                            'disponible' => 'success',

                            'vendida' => 'warning',

                            'activa' => 'info',

                            'vencida' => 'danger',

                            'cancelada' => 'gray',

                            default => 'gray',
                        }
                    ),

                TextColumn::make('dias_restantes')
                    ->label('Días restantes')

                    ->state(function ($record) {

                        if (!$record->fecha_vencimiento) {
                            return 'No activada';
                        }

                        $dias = now()
                            ->startOfDay()
                            ->diffInDays(
                                Carbon::parse(
                                    $record->fecha_vencimiento
                                )->startOfDay(),
                                false
                            );

                        if ($dias < 0) {
                            return abs($dias) . ' días vencida';
                        }

                        return $dias . ' días';
                    })

                    ->badge()

                    ->color(function ($record) {

                        if (!$record->fecha_vencimiento) {
                            return 'gray';
                        }

                        $dias = now()
                            ->startOfDay()
                            ->diffInDays(
                                Carbon::parse(
                                    $record->fecha_vencimiento
                                )->startOfDay(),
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

                        if (!$record->fecha_vencimiento) {
                            return '⚪ Disponible';
                        }

                        $dias = now()
                            ->startOfDay()
                            ->diffInDays(
                                Carbon::parse(
                                    $record->fecha_vencimiento
                                )->startOfDay(),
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

                        if (!$record->fecha_vencimiento) {
                            return 'gray';
                        }

                        $dias = now()
                            ->startOfDay()
                            ->diffInDays(
                                Carbon::parse(
                                    $record->fecha_vencimiento
                                )->startOfDay(),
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

                Filter::make('disponibles')
                    ->label('🟢 Disponibles')
                    ->query(
                        fn (Builder $query) =>
                            $query->where(
                                'estatus',
                                'disponible'
                            )
                    ),

                Filter::make('vendidas')
                    ->label('🟡 Vendidas')
                    ->query(
                        fn (Builder $query) =>
                            $query->where(
                                'estatus',
                                'vendida'
                            )
                    ),

                Filter::make('activas')
                    ->label('🔵 Activas')
                    ->query(
                        fn (Builder $query) =>
                            $query->where(
                                'estatus',
                                'activa'
                            )
                    ),

                Filter::make('vencidas_estado')
                    ->label('🔴 Vencidas')
                    ->query(
                        fn (Builder $query) =>
                            $query->where(
                                'estatus',
                                'vencida'
                            )
                    ),

                Filter::make('canceladas')
                    ->label('⚫ Canceladas')
                    ->query(
                        fn (Builder $query) =>
                            $query->where(
                                'estatus',
                                'cancelada'
                            )
                    ),

            ])

            ->recordActions([

    Action::make('vender')

        ->label('🟡 Vender')

        ->icon('heroicon-o-currency-dollar')

        ->color('warning')

        ->visible(fn ($record) =>
            $record->estatus === Licencia::DISPONIBLE
        )

        ->requiresConfirmation()

        ->action(function ($record) {

            $record->estatus = Licencia::VENDIDA;

            $record->fecha_venta = now();

            $record->save();

            Notification::make()
                ->title('Licencia marcada como vendida')
                ->success()
                ->send();
        }),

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