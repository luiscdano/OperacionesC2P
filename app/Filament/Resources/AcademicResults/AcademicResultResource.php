<?php

namespace App\Filament\Resources\AcademicResults;

use App\Filament\Resources\AcademicResults\Pages\CreateAcademicResult;
use App\Filament\Resources\AcademicResults\Pages\EditAcademicResult;
use App\Filament\Resources\AcademicResults\Pages\ListAcademicResults;
use App\Filament\Resources\AcademicResults\Schemas\AcademicResultForm;
use App\Filament\Resources\AcademicResults\Tables\AcademicResultsTable;
use App\Models\AcademicResult;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AcademicResultResource extends Resource
{
    protected static ?string $model = AcademicResult::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ClipboardDocumentCheck;

    protected static ?string $modelLabel = 'resultado académico';

    protected static ?string $pluralModelLabel = 'Resultados académicos';

    protected static ?string $navigationLabel = 'Resultados académicos';

    protected static ?int $navigationSort = 21;

    protected static ?string $recordTitleAttribute = 'student_name';

    public static function form(Schema $schema): Schema
    {
        return AcademicResultForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AcademicResultsTable::configure($table);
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
            'index' => ListAcademicResults::route('/'),
            'create' => CreateAcademicResult::route('/create'),
            'edit' => EditAcademicResult::route('/{record}/edit'),
        ];
    }
}
