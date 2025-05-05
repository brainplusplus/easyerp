<?php

namespace App\Filament\Resources\HrJobCategoryResource\Pages;

use App\Filament\Resources\HrJobCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditHrJobCategory extends EditRecord
{
    protected static string $resource = HrJobCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
