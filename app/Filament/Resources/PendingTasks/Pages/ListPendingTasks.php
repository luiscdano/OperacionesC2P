<?php

namespace App\Filament\Resources\PendingTasks\Pages;

use App\Filament\Resources\PendingTasks\PendingTaskResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPendingTasks extends ListRecords
{
    protected static string $resource = PendingTaskResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
