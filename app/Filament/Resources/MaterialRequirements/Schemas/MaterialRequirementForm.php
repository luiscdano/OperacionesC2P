<?php

namespace App\Filament\Resources\MaterialRequirements\Schemas;

use App\Support\C2pOptions;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MaterialRequirementForm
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
                Select::make('material_id')
                    ->label('Material')
                    ->relationship('material', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('status')
                    ->label('Estado')
                    ->options(C2pOptions::requirementStatus())
                    ->default('pending')
                    ->required()
                    ->native(false),
                TextInput::make('required_quantity')
                    ->label('Cantidad requerida')
                    ->numeric()
                    ->minValue(0)
                    ->default(0)
                    ->required(),
                TextInput::make('ordered_quantity')
                    ->label('Cantidad ordenada')
                    ->numeric()
                    ->minValue(0)
                    ->default(0)
                    ->required(),
                TextInput::make('received_quantity')
                    ->label('Cantidad recibida')
                    ->numeric()
                    ->minValue(0)
                    ->default(0)
                    ->required(),
                TextInput::make('used_quantity')
                    ->label('Cantidad utilizada')
                    ->numeric()
                    ->minValue(0)
                    ->default(0)
                    ->required(),
                TextInput::make('unit_cost')
                    ->label('Costo unitario')
                    ->numeric()
                    ->minValue(0)
                    ->prefix('RD$'),
                Textarea::make('notes')
                    ->label('Observaciones')
                    ->rows(4)
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }
}
