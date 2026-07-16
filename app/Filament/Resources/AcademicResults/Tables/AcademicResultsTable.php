<?php

namespace App\Filament\Resources\AcademicResults\Tables;

use App\Support\C2pOptions;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AcademicResultsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('academicSubject.name')
                    ->label('Materia')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('student_name')
                    ->label('Estudiante')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('evaluation_name')
                    ->label('Evaluación')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('score')
                    ->label('Calificación')
                    ->sortable(),
                TextColumn::make('max_score')
                    ->label('Máxima')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Estado')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => C2pOptions::label(C2pOptions::academicResultStatus(), $state))
                    ->color(fn (?string $state): string => C2pOptions::statusColor($state))
                    ->sortable(),
                TextColumn::make('evaluated_at')
                    ->label('Fecha')
                    ->date('d/m/Y')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('academic_subject_id')
                    ->label('Materia')
                    ->relationship('academicSubject', 'name')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('status')
                    ->label('Estado')
                    ->options(C2pOptions::academicResultStatus()),
            ])
            ->defaultSort('evaluated_at', 'desc')
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
