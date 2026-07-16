<?php

namespace App\Filament\Resources\AcademicSubjects\Schemas;

use App\Support\C2pOptions;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AcademicSubjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code')
                    ->label('Código')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                TextInput::make('name')
                    ->label('Materia')
                    ->required()
                    ->maxLength(255),
                TextInput::make('area')
                    ->label('Área')
                    ->maxLength(255),
                TextInput::make('level')
                    ->label('Nivel')
                    ->maxLength(255),
                TextInput::make('teacher_name')
                    ->label('Docente')
                    ->maxLength(255),
                TextInput::make('credits')
                    ->label('Créditos')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(99),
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
