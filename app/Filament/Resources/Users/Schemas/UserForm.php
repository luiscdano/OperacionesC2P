<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Support\C2pOptions;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nombre')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->label('Correo')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                TextInput::make('password')
                    ->label('Contraseña')
                    ->password()
                    ->revealable()
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->maxLength(255),
                Select::make('role')
                    ->label('Rol')
                    ->options(C2pOptions::userRole())
                    ->default('operator')
                    ->required()
                    ->native(false),
                Select::make('status')
                    ->label('Estado')
                    ->options(C2pOptions::activeStatus())
                    ->default('active')
                    ->required()
                    ->native(false),
            ])
            ->columns([
                'default' => 1,
                'md' => 2,
            ]);
    }
}
