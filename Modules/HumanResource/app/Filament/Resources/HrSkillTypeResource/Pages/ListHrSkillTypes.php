<?php

namespace Modules\HumanResource\Filament\Resources\HrSkillTypeResource\Pages;

use Modules\HumanResource\Filament\Resources\HrSkillTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHrSkillTypes extends ListRecords
{
    protected static string $resource = HrSkillTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
