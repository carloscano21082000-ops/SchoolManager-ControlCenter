<?php

namespace App\Filament\Resources\CodigoLicencias;

use App\Filament\Resources\CodigoLicencias\Pages\CreateCodigoLicencia;
use App\Filament\Resources\CodigoLicencias\Pages\EditCodigoLicencia;
use App\Filament\Resources\CodigoLicencias\Pages\ListCodigoLicencias;
use App\Filament\Resources\CodigoLicencias\Schemas\CodigoLicenciaForm;
use App\Filament\Resources\CodigoLicencias\Tables\CodigoLicenciasTable;
use App\Models\CodigoLicencia;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CodigoLicenciaResource extends Resource
{
    protected static ?string $model = CodigoLicencia::class;

protected static string|BackedEnum|null $navigationIcon =
    Heroicon::OutlinedKey;

protected static ?string $navigationLabel = 'Códigos de Licencia';

protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'codigo';

    public static function form(Schema $schema): Schema
    {
        return CodigoLicenciaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CodigoLicenciasTable::configure($table);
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
            'index' => ListCodigoLicencias::route('/'),
            'create' => CreateCodigoLicencia::route('/create'),
            'edit' => EditCodigoLicencia::route('/{record}/edit'),
        ];
    }
}
