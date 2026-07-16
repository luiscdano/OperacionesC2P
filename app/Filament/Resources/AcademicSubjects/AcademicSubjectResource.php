<?php

namespace App\Filament\Resources\AcademicSubjects;

use App\Filament\Resources\AcademicSubjects\Pages\CreateAcademicSubject;
use App\Filament\Resources\AcademicSubjects\Pages\EditAcademicSubject;
use App\Filament\Resources\AcademicSubjects\Pages\ListAcademicSubjects;
use App\Filament\Resources\AcademicSubjects\Schemas\AcademicSubjectForm;
use App\Filament\Resources\AcademicSubjects\Tables\AcademicSubjectsTable;
use App\Models\AcademicSubject;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AcademicSubjectResource extends Resource
{
    protected static ?string $model = AcademicSubject::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::AcademicCap;

    protected static ?string $modelLabel = 'materia';

    protected static ?string $pluralModelLabel = 'Materias';

    protected static ?string $navigationLabel = 'Materias';

    protected static ?int $navigationSort = 20;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return AcademicSubjectForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AcademicSubjectsTable::configure($table);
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
            'index' => ListAcademicSubjects::route('/'),
            'create' => CreateAcademicSubject::route('/create'),
            'edit' => EditAcademicSubject::route('/{record}/edit'),
        ];
    }
}
