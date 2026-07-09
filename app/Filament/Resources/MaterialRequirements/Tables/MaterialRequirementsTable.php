<?php

namespace App\Filament\Resources\MaterialRequirements\Tables;

use App\Support\C2pOptions;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MaterialRequirementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('project.name')
                    ->label('Proyecto')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('discipline.name')
                    ->label('Disciplina')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('material.name')
                    ->label('Material')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('required_quantity')
                    ->label('Requerido')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),
                TextColumn::make('ordered_quantity')
                    ->label('Ordenado')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),
                TextColumn::make('received_quantity')
                    ->label('Recibido')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),
                TextColumn::make('used_quantity')
                    ->label('Usado')
                    ->numeric(decimalPlaces: 2)
                    ->toggleable(),
                TextColumn::make('pending_quantity')
                    ->label('Pendiente')
                    ->numeric(decimalPlaces: 2),
                TextColumn::make('status')
                    ->label('Estado')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => C2pOptions::label(C2pOptions::requirementStatus(), $state))
                    ->color(fn (?string $state): string => C2pOptions::statusColor($state)),
            ])
            ->filters([
                SelectFilter::make('project_id')
                    ->label('Proyecto')
                    ->relationship('project', 'name')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('status')
                    ->label('Estado')
                    ->options(C2pOptions::requirementStatus()),
            ])
            ->defaultSort('created_at', 'desc')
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
