<?php

namespace App\Filament\Resources\SystemAudits;

use App\Filament\Resources\SystemAudits\Pages\CreateSystemAudit;
use App\Filament\Resources\SystemAudits\Pages\EditSystemAudit;
use App\Filament\Resources\SystemAudits\Pages\ListSystemAudits;
use App\Filament\Resources\SystemAudits\Schemas\SystemAuditForm;
use App\Filament\Resources\SystemAudits\Tables\SystemAuditsTable;
use App\Models\SystemAudit;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SystemAuditResource extends Resource
{
    protected static ?string $model = SystemAudit::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ShieldCheck;

    protected static ?string $modelLabel = 'auditoría';

    protected static ?string $pluralModelLabel = 'Auditoría general';

    protected static ?string $navigationLabel = 'Auditoría general';

    protected static ?int $navigationSort = 96;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return SystemAuditForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SystemAuditsTable::configure($table);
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
            'index' => ListSystemAudits::route('/'),
            'create' => CreateSystemAudit::route('/create'),
            'edit' => EditSystemAudit::route('/{record}/edit'),
        ];
    }
}
