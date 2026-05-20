<?php

namespace Modules\HumanResource\Filament\Resources\HrSkillResource\Pages;

use Modules\HumanResource\Filament\Resources\HrSkillResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHrSkills extends ListRecords
{
    protected static string $resource = HrSkillResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
