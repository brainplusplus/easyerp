<?php

namespace App\Filament\Resources\HrSkillResource\Pages;

use App\Filament\Resources\HrSkillResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditHrSkill extends EditRecord
{
    protected static string $resource = HrSkillResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
