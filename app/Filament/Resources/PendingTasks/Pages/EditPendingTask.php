<?php

namespace App\Filament\Resources\PendingTasks\Pages;

use App\Filament\Resources\PendingTasks\PendingTaskResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPendingTask extends EditRecord
{
    protected static string $resource = PendingTaskResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
