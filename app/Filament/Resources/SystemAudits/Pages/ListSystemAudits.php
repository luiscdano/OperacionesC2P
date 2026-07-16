<?php

namespace App\Filament\Resources\SystemAudits\Pages;

use App\Filament\Resources\SystemAudits\SystemAuditResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSystemAudits extends ListRecords
{
    protected static string $resource = SystemAuditResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
