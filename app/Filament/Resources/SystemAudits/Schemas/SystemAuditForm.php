<?php

namespace App\Filament\Resources\SystemAudits\Schemas;

use App\Support\C2pOptions;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SystemAuditForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Título')
                    ->required()
                    ->maxLength(255),
                Select::make('area')
                    ->label('Área')
                    ->options(C2pOptions::auditArea())
                    ->required()
                    ->native(false),
                Select::make('severity')
                    ->label('Severidad')
                    ->options(C2pOptions::auditSeverity())
                    ->default('medium')
                    ->required()
                    ->native(false),
                Select::make('status')
                    ->label('Estado')
                    ->options(C2pOptions::auditStatus())
                    ->default('open')
                    ->required()
                    ->native(false),
                TextInput::make('audited_by')
                    ->label('Auditado por')
                    ->maxLength(255),
                DatePicker::make('audited_at')
                    ->label('Fecha de auditoría'),
                DatePicker::make('due_date')
                    ->label('Fecha compromiso'),
                Textarea::make('summary')
                    ->label('Resumen')
                    ->rows(3)
                    ->columnSpanFull(),
                Textarea::make('recommendations')
                    ->label('Recomendaciones')
                    ->rows(3)
                    ->columnSpanFull(),
                Repeater::make('items')
                    ->label('Hallazgos y controles')
                    ->relationship()
                    ->schema([
                        TextInput::make('check_name')
                            ->label('Control revisado')
                            ->required()
                            ->maxLength(255),
                        Select::make('result')
                            ->label('Resultado')
                            ->options(C2pOptions::auditResult())
                            ->default('observation')
                            ->required()
                            ->native(false),
                        Select::make('severity')
                            ->label('Severidad')
                            ->options(C2pOptions::auditSeverity())
                            ->default('medium')
                            ->required()
                            ->native(false),
                        DatePicker::make('resolved_at')
                            ->label('Fecha de resolución'),
                        Textarea::make('evidence')
                            ->label('Evidencia')
                            ->rows(2)
                            ->columnSpanFull(),
                        Textarea::make('corrective_action')
                            ->label('Acción correctiva')
                            ->rows(2)
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->defaultItems(1)
                    ->addActionLabel('Agregar hallazgo')
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }
}
