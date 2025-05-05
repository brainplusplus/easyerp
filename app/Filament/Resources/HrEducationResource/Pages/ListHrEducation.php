<?php

namespace App\Filament\Resources\HrEducationResource\Pages;

use App\Filament\Resources\HrEducationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHrEducation extends ListRecords
{
    protected static string $resource = HrEducationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
