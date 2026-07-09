<?php

namespace App\Filament\Resources\PendingTasks\Pages;

use App\Filament\Resources\PendingTasks\PendingTaskResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePendingTask extends CreateRecord
{
    protected static string $resource = PendingTaskResource::class;
}
