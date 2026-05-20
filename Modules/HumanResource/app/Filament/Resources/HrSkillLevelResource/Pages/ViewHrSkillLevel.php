<?php

namespace Modules\HumanResource\Filament\Resources\HrSkillLevelResource\Pages;

use Filament\Resources\Pages\ViewRecord;
use Modules\HumanResource\Filament\Resources\HrSkillLevelResource;
use Filament\Actions;

class ViewHrSkillLevel extends ViewRecord
{
    protected static string $resource = HrSkillLevelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('back')
                ->url(static::getResource()::getUrl()) // or you can use url(static::getResource()::getUrl())
                ->button()
                ->color('info'),
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
