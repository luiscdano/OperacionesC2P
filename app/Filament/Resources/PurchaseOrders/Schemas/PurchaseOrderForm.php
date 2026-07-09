<?php

namespace App\Filament\Resources\PurchaseOrders\Schemas;

use App\Support\C2pOptions;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PurchaseOrderForm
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
                Select::make('supplier_id')
                    ->label('Suplidor')
                    ->relationship('supplier', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('order_number')
                    ->label('Número de orden')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                Select::make('status')
                    ->label('Estado')
                    ->options(C2pOptions::purchaseStatus())
                    ->default('quoted')
                    ->required()
                    ->native(false),
                DatePicker::make('order_date')
                    ->label('Fecha de orden'),
                DatePicker::make('expected_delivery_date')
                    ->label('Entrega estimada'),
                TextInput::make('subtotal')
                    ->label('Subtotal')
                    ->numeric()
                    ->minValue(0)
                    ->default(0)
                    ->prefix('RD$')
                    ->required(),
                TextInput::make('tax')
                    ->label('Impuestos')
                    ->numeric()
                    ->minValue(0)
                    ->default(0)
                    ->prefix('RD$')
                    ->required(),
                TextInput::make('total')
                    ->label('Total')
                    ->numeric()
                    ->minValue(0)
                    ->default(0)
                    ->prefix('RD$')
                    ->required(),
                Repeater::make('items')
                    ->label('Materiales de la compra')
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
                        TextInput::make('unit_price')
                            ->label('Precio unitario')
                            ->numeric()
                            ->minValue(0)
                            ->prefix('RD$')
                            ->required(),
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
