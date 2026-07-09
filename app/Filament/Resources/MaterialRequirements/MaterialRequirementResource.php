<?php

namespace App\Filament\Resources\MaterialRequirements;

use App\Filament\Resources\MaterialRequirements\Pages\CreateMaterialRequirement;
use App\Filament\Resources\MaterialRequirements\Pages\EditMaterialRequirement;
use App\Filament\Resources\MaterialRequirements\Pages\ListMaterialRequirements;
use App\Filament\Resources\MaterialRequirements\Schemas\MaterialRequirementForm;
use App\Filament\Resources\MaterialRequirements\Tables\MaterialRequirementsTable;
use App\Models\MaterialRequirement;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MaterialRequirementResource extends Resource
{
    protected static ?string $model = MaterialRequirement::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ClipboardDocumentList;

    protected static ?string $modelLabel = 'requerimiento';

    protected static ?string $pluralModelLabel = 'Requerimientos';

    protected static ?string $navigationLabel = 'Requerimientos';

    protected static ?int $navigationSort = 5;

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return MaterialRequirementForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MaterialRequirementsTable::configure($table);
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
            'index' => ListMaterialRequirements::route('/'),
            'create' => CreateMaterialRequirement::route('/create'),
            'edit' => EditMaterialRequirement::route('/{record}/edit'),
        ];
    }
}
