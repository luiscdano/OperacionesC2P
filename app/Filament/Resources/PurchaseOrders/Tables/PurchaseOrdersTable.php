<?php

namespace App\Filament\Resources\PurchaseOrders\Tables;

use App\Support\C2pOptions;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PurchaseOrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order_number')
                    ->label('Orden')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('project.name')
                    ->label('Proyecto')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('supplier.name')
                    ->label('Suplidor')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('order_date')
                    ->label('Fecha')
                    ->date('d/m/Y')
                    ->sortable(),
                TextColumn::make('expected_delivery_date')
                    ->label('Entrega estimada')
                    ->date('d/m/Y')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('status')
                    ->label('Estado')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => C2pOptions::label(C2pOptions::purchaseStatus(), $state))
                    ->color(fn (?string $state): string => C2pOptions::statusColor($state))
                    ->sortable(),
                TextColumn::make('total')
                    ->label('Total')
                    ->money('DOP')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Estado')
                    ->options(C2pOptions::purchaseStatus()),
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
