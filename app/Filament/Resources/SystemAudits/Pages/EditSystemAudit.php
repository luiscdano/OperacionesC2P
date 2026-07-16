<?php

namespace App\Filament\Resources\SystemAudits\Pages;

use App\Filament\Resources\SystemAudits\SystemAuditResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSystemAudit extends EditRecord
{
    protected static string $resource = SystemAuditResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
