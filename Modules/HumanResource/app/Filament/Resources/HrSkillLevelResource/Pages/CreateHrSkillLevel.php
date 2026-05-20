<?php

namespace Modules\HumanResource\Filament\Resources\HrSkillLevelResource\Pages;

use Modules\HumanResource\Filament\Resources\HrSkillLevelResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateHrSkillLevel extends CreateRecord
{
    protected static string $resource = HrSkillLevelResource::class;
    protected function getRedirectUrl(): string
    {
        // Redirect to the view page of the updated record
        return $this->getResource()::getUrl('index');
    }
}
