<?php

namespace App\Filament\Resources\PendingTasks\Schemas;

use App\Support\C2pOptions;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PendingTaskForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('project_id')
                    ->label('Proyecto')
                    ->relationship('project', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('title')
                    ->label('Título')
                    ->required()
                    ->maxLength(255),
                Select::make('type')
                    ->label('Tipo')
                    ->options(C2pOptions::taskType())
                    ->default('other')
                    ->required()
                    ->native(false),
                TextInput::make('responsible')
                    ->label('Responsable')
                    ->maxLength(255),
                DatePicker::make('due_date')
                    ->label('Fecha límite'),
                Select::make('priority')
                    ->label('Prioridad')
                    ->options(C2pOptions::priority())
                    ->default('medium')
                    ->required()
                    ->native(false),
                Select::make('status')
                    ->label('Estado')
                    ->options(C2pOptions::taskStatus())
                    ->default('pending')
                    ->required()
                    ->native(false),
                Textarea::make('notes')
                    ->label('Observaciones')
                    ->rows(4)
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }
}
