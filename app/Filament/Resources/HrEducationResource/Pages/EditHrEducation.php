<?php

namespace App\Filament\Resources\HrEducationResource\Pages;

use App\Filament\Resources\HrEducationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditHrEducation extends EditRecord
{
    protected static string $resource = HrEducationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
