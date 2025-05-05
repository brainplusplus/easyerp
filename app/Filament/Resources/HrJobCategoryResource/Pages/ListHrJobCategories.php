<?php

namespace App\Filament\Resources\HrJobCategoryResource\Pages;

use App\Filament\Resources\HrJobCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHrJobCategories extends ListRecords
{
    protected static string $resource = HrJobCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
