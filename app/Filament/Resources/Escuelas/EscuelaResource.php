<?php

namespace App\Filament\Resources\Escuelas;

use App\Filament\Resources\Escuelas\Pages\CreateEscuela;
use App\Filament\Resources\Escuelas\Pages\EditEscuela;
use App\Filament\Resources\Escuelas\Pages\ListEscuelas;
use App\Filament\Resources\Escuelas\Pages\ViewEscuela;
use App\Filament\Resources\Escuelas\Schemas\EscuelaForm;
use App\Filament\Resources\Escuelas\Schemas\EscuelaInfolist;
use App\Filament\Resources\Escuelas\Tables\EscuelasTable;
use App\Models\Escuela;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class EscuelaResource extends Resource
{
    protected static ?string $model = Escuela::class;

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedUserGroup;

    protected static ?string $navigationLabel = 'Clientes';

    protected static ?string $modelLabel = 'Cliente';

    protected static ?string $pluralModelLabel = 'Clientes';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'nombre';

    public static function form(Schema $schema): Schema
    {
        return EscuelaForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return EscuelaInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EscuelasTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEscuelas::route('/'),
            'create' => CreateEscuela::route('/create'),
            'view' => ViewEscuela::route('/{record}'),
            'edit' => EditEscuela::route('/{record}/edit'),
        ];
    }
}
