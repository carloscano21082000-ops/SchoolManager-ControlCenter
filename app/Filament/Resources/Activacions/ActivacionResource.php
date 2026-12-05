<?php

namespace App\Filament\Resources\Activacions;

use App\Filament\Resources\Activacions\Pages\CreateActivacion;
use App\Filament\Resources\Activacions\Pages\EditActivacion;
use App\Filament\Resources\Activacions\Pages\ListActivacions;
use App\Filament\Resources\Activacions\Pages\ViewActivacion;
use App\Filament\Resources\Activacions\Schemas\ActivacionForm;
use App\Filament\Resources\Activacions\Schemas\ActivacionInfolist;
use App\Filament\Resources\Activacions\Tables\ActivacionsTable;
use App\Models\Activacion;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ActivacionResource extends Resource
{
    protected static ?string $model = Activacion::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'equipo_id';

    public static function form(Schema $schema): Schema
    {
        return ActivacionForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ActivacionInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ActivacionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListActivacions::route('/'),
            'create' => CreateActivacion::route('/create'),
            'view' => ViewActivacion::route('/{record}'),
            'edit' => EditActivacion::route('/{record}/edit'),
        ];
    }
}
