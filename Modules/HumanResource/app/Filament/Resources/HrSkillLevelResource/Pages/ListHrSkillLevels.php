<?php

namespace Modules\HumanResource\Filament\Resources\HrSkillLevelResource\Pages;

use Modules\HumanResource\Filament\Resources\HrSkillLevelResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHrSkillLevels extends ListRecords
{
    protected static string $resource = HrSkillLevelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
