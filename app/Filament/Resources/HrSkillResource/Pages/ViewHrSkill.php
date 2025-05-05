<?php

namespace App\Filament\Resources\HrSkillResource\Pages;

use App\Filament\Resources\HrSkillResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewHrSkill extends ViewRecord
{
    protected static string $resource = HrSkillResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
