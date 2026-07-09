<?php

namespace App\Filament\Resources\PendingTasks;

use App\Filament\Resources\PendingTasks\Pages\CreatePendingTask;
use App\Filament\Resources\PendingTasks\Pages\EditPendingTask;
use App\Filament\Resources\PendingTasks\Pages\ListPendingTasks;
use App\Filament\Resources\PendingTasks\Schemas\PendingTaskForm;
use App\Filament\Resources\PendingTasks\Tables\PendingTasksTable;
use App\Models\PendingTask;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PendingTaskResource extends Resource
{
    protected static ?string $model = PendingTask::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ExclamationTriangle;

    protected static ?string $modelLabel = 'pendiente';

    protected static ?string $pluralModelLabel = 'Pendientes';

    protected static ?string $navigationLabel = 'Pendientes';

    protected static ?int $navigationSort = 9;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return PendingTaskForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PendingTasksTable::configure($table);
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
            'index' => ListPendingTasks::route('/'),
            'create' => CreatePendingTask::route('/create'),
            'edit' => EditPendingTask::route('/{record}/edit'),
        ];
    }
}
