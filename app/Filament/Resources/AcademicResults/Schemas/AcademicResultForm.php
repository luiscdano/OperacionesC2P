<?php

namespace App\Filament\Resources\AcademicResults\Schemas;

use App\Support\C2pOptions;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AcademicResultForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('academic_subject_id')
                    ->label('Materia')
                    ->relationship('academicSubject', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('student_name')
                    ->label('Estudiante')
                    ->required()
                    ->maxLength(255),
                TextInput::make('evaluation_name')
                    ->label('Evaluación')
                    ->required()
                    ->maxLength(255),
                TextInput::make('score')
                    ->label('Calificación')
                    ->numeric()
                    ->minValue(0)
                    ->required(),
                TextInput::make('max_score')
                    ->label('Puntuación máxima')
                    ->numeric()
                    ->minValue(1)
                    ->default(100)
                    ->required(),
                Select::make('status')
                    ->label('Estado')
                    ->options(C2pOptions::academicResultStatus())
                    ->default('pending')
                    ->required()
                    ->native(false),
                DatePicker::make('evaluated_at')
                    ->label('Fecha de evaluación'),
                Textarea::make('notes')
                    ->label('Observaciones')
                    ->rows(4)
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }
}
