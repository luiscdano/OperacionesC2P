<?php

namespace App\Filament\Resources\MaterialRequirements\Pages;

use App\Filament\Resources\MaterialRequirements\MaterialRequirementResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMaterialRequirement extends EditRecord
{
    protected static string $resource = MaterialRequirementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
