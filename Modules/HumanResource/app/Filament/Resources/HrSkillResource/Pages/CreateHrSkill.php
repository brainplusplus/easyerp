<?php

namespace Modules\HumanResource\Filament\Resources\HrSkillResource\Pages;

use Modules\HumanResource\Filament\Resources\HrSkillResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateHrSkill extends CreateRecord
{
    protected static string $resource = HrSkillResource::class;
    protected function getRedirectUrl(): string
    {
        // Redirect to the view page of the updated record
        return $this->getResource()::getUrl('index');
    }
}
