<?php

namespace App\Filament\Resources\SystemAudits\Tables;

use App\Support\C2pOptions;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SystemAuditsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Auditoría')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('area')
                    ->label('Área')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => C2pOptions::label(C2pOptions::auditArea(), $state))
                    ->sortable(),
                TextColumn::make('severity')
                    ->label('Severidad')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => C2pOptions::label(C2pOptions::auditSeverity(), $state))
                    ->color(fn (?string $state): string => C2pOptions::priorityColor($state))
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Estado')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => C2pOptions::label(C2pOptions::auditStatus(), $state))
                    ->color(fn (?string $state): string => C2pOptions::statusColor($state))
                    ->sortable(),
                TextColumn::make('audited_by')
                    ->label('Auditado por')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('audited_at')
                    ->label('Fecha')
                    ->date('d/m/Y')
                    ->sortable(),
                TextColumn::make('due_date')
                    ->label('Compromiso')
                    ->date('d/m/Y')
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('area')
                    ->label('Área')
                    ->options(C2pOptions::auditArea()),
                SelectFilter::make('severity')
                    ->label('Severidad')
                    ->options(C2pOptions::auditSeverity()),
                SelectFilter::make('status')
                    ->label('Estado')
                    ->options(C2pOptions::auditStatus()),
            ])
            ->defaultSort('audited_at', 'desc')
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
