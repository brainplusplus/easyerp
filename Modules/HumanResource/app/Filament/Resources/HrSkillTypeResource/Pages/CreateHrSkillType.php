<?php

namespace Modules\HumanResource\Filament\Resources\HrSkillTypeResource\Pages;

use Modules\HumanResource\Filament\Resources\HrSkillTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateHrSkillType extends CreateRecord
{
    protected static string $resource = HrSkillTypeResource::class;
    protected function getRedirectUrl(): string
    {
        // Redirect to the view page of the updated record
        return $this->getResource()::getUrl('index');
    }
}
