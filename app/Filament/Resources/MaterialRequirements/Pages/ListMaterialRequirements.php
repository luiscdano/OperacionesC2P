<?php

namespace App\Filament\Resources\MaterialRequirements\Pages;

use App\Filament\Resources\MaterialRequirements\MaterialRequirementResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMaterialRequirements extends ListRecords
{
    protected static string $resource = MaterialRequirementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
