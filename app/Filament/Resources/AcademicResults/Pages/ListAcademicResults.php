<?php

namespace App\Filament\Resources\AcademicResults\Pages;

use App\Filament\Resources\AcademicResults\AcademicResultResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAcademicResults extends ListRecords
{
    protected static string $resource = AcademicResultResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
