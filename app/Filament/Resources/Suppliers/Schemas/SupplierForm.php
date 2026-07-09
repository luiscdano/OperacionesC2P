<?php

namespace App\Filament\Resources\Suppliers\Schemas;

use App\Support\C2pOptions;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SupplierForm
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
                TextInput::make('contact_name')
                    ->label('Contacto')
                    ->maxLength(255),
                TextInput::make('phone')
                    ->label('Teléfono')
                    ->tel()
                    ->maxLength(255),
                TextInput::make('email')
                    ->label('Correo')
                    ->email()
                    ->maxLength(255),
                TextInput::make('rnc')
                    ->label('RNC')
                    ->maxLength(255),
                Select::make('status')
                    ->label('Estado')
                    ->options(C2pOptions::activeStatus())
                    ->default('active')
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
