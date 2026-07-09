<?php

namespace App\Filament\Resources\Projects\Schemas;

use App\Support\C2pOptions;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nombre del proyecto')
                    ->required()
                    ->maxLength(255),
                TextInput::make('location')
                    ->label('Ubicación')
                    ->maxLength(255),
                TextInput::make('client_name')
                    ->label('Cliente')
                    ->maxLength(255),
                TextInput::make('responsible')
                    ->label('Responsable')
                    ->maxLength(255),
                Select::make('status')
                    ->label('Estado')
                    ->options(C2pOptions::projectStatus())
                    ->default('active')
                    ->required()
                    ->native(false),
                DatePicker::make('start_date')
                    ->label('Fecha de inicio'),
                Textarea::make('notes')
                    ->label('Observaciones')
                    ->rows(4)
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }
}
