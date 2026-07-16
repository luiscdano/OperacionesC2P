<?php

namespace App\Filament\Resources\Quizzes\Schemas;

use App\Support\C2pOptions;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class QuizForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Título')
                    ->required()
                    ->maxLength(255),
                TextInput::make('subject_name')
                    ->label('Materia')
                    ->maxLength(255),
                Select::make('status')
                    ->label('Estado')
                    ->options(C2pOptions::quizStatus())
                    ->default('draft')
                    ->required()
                    ->native(false),
                TextInput::make('duration_minutes')
                    ->label('Duración en minutos')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(999),
                TextInput::make('passing_score')
                    ->label('Puntuación mínima')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100)
                    ->default(70)
                    ->required(),
                DatePicker::make('published_at')
                    ->label('Fecha de publicación'),
                Textarea::make('description')
                    ->label('Descripción')
                    ->rows(3)
                    ->columnSpanFull(),
                Repeater::make('questions')
                    ->label('Preguntas')
                    ->relationship()
                    ->schema([
                        Textarea::make('prompt')
                            ->label('Pregunta')
                            ->required()
                            ->rows(2)
                            ->columnSpanFull(),
                        Select::make('type')
                            ->label('Tipo')
                            ->options(C2pOptions::quizQuestionType())
                            ->default('single_choice')
                            ->required()
                            ->native(false),
                        TextInput::make('points')
                            ->label('Puntos')
                            ->numeric()
                            ->minValue(0)
                            ->default(1)
                            ->required(),
                        TextInput::make('sort_order')
                            ->label('Orden')
                            ->numeric()
                            ->minValue(1)
                            ->default(1)
                            ->required(),
                        Textarea::make('explanation')
                            ->label('Explicación')
                            ->rows(2)
                            ->columnSpanFull(),
                        Repeater::make('options')
                            ->label('Opciones')
                            ->relationship()
                            ->schema([
                                TextInput::make('option_text')
                                    ->label('Opción')
                                    ->required()
                                    ->maxLength(255),
                                Toggle::make('is_correct')
                                    ->label('Correcta'),
                                TextInput::make('sort_order')
                                    ->label('Orden')
                                    ->numeric()
                                    ->minValue(1)
                                    ->default(1)
                                    ->required(),
                                TextInput::make('feedback')
                                    ->label('Retroalimentación')
                                    ->maxLength(255),
                            ])
                            ->columns(2)
                            ->defaultItems(2)
                            ->addActionLabel('Agregar opción')
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->defaultItems(1)
                    ->addActionLabel('Agregar pregunta')
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }
}
