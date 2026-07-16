<?php

namespace App\Filament\Resources\AcademicResults\Pages;

use App\Filament\Resources\AcademicResults\AcademicResultResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAcademicResult extends EditRecord
{
    protected static string $resource = AcademicResultResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
