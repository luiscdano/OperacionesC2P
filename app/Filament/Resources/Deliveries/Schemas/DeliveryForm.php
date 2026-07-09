<?php

namespace App\Filament\Resources\Deliveries\Schemas;

use App\Support\C2pOptions;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DeliveryForm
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
                Select::make('purchase_order_id')
                    ->label('Compra relacionada')
                    ->relationship('purchaseOrder', 'order_number')
                    ->searchable()
                    ->preload(),
                TextInput::make('received_by')
                    ->label('Recibido por')
                    ->required()
                    ->maxLength(255),
                DatePicker::make('delivery_date')
                    ->label('Fecha de entrega'),
                Select::make('status')
                    ->label('Estado')
                    ->options(C2pOptions::deliveryStatus())
                    ->default('pending')
                    ->required()
                    ->native(false),
                Textarea::make('notes')
                    ->label('Observaciones')
                    ->rows(4)
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }
}
