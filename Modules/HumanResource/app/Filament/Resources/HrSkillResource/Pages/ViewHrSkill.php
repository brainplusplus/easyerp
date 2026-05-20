<?php

namespace Modules\HumanResource\Filament\Resources\HrSkillResource\Pages;

use Filament\Resources\Pages\ViewRecord;
use Modules\HumanResource\Filament\Resources\HrSkillResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class ViewHrSkill extends ViewRecord
{
    protected static string $resource = HrSkillResource::class;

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
