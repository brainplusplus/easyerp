<?php

namespace App\Filament\Resources\HrEducationResource\Pages;

use App\Filament\Resources\HrEducationResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewHrEducation extends ViewRecord
{
    protected static string $resource = HrEducationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
