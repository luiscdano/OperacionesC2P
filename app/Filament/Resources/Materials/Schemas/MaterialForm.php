<?php

namespace App\Filament\Resources\Materials\Schemas;

use App\Support\C2pOptions;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MaterialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nombre')
                    ->required()
                    ->maxLength(255),
                TextInput::make('category')
                    ->label('Categoría')
                    ->maxLength(255),
                TextInput::make('unit')
                    ->label('Unidad')
                    ->default('unidad')
                    ->required()
                    ->maxLength(30),
                Select::make('status')
                    ->label('Estado')
                    ->options(C2pOptions::activeStatus())
                    ->default('active')
                    ->required()
                    ->native(false),
                Textarea::make('description')
                    ->label('Descripción')
                    ->rows(4)
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }
}
