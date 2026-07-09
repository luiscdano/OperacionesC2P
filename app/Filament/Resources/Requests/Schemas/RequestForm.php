<?php

namespace App\Filament\Resources\Requests\Schemas;

use App\Support\C2pOptions;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class RequestForm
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
                Select::make('discipline_id')
                    ->label('Disciplina')
                    ->relationship('discipline', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('requested_by')
                    ->label('Solicitado por')
                    ->required()
                    ->maxLength(255),
                Select::make('priority')
                    ->label('Prioridad')
                    ->options(C2pOptions::priority())
                    ->default('medium')
                    ->required()
                    ->native(false),
                DatePicker::make('required_date')
                    ->label('Fecha requerida'),
                Select::make('status')
                    ->label('Estado')
                    ->options(C2pOptions::requestStatus())
                    ->default('pending')
                    ->required()
                    ->native(false),
                Repeater::make('items')
                    ->label('Materiales solicitados')
                    ->relationship()
                    ->schema([
                        Select::make('material_id')
                            ->label('Material')
                            ->relationship('material', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        TextInput::make('quantity')
                            ->label('Cantidad')
                            ->numeric()
                            ->minValue(0.01)
                            ->required(),
                        TextInput::make('notes')
                            ->label('Observación')
                            ->maxLength(255),
                    ])
                    ->columns(3)
                    ->defaultItems(1)
                    ->addActionLabel('Agregar material')
                    ->columnSpanFull(),
                Textarea::make('notes')
                    ->label('Observaciones')
                    ->rows(4)
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }
}
