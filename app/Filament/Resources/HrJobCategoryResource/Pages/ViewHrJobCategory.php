<?php

namespace App\Filament\Resources\HrJobCategoryResource\Pages;

use App\Filament\Resources\HrJobCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewHrJobCategory extends ViewRecord
{
    protected static string $resource = HrJobCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
