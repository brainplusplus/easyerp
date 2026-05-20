<?php

namespace Modules\HumanResource\Filament\Resources\HrWorkingTypeResource\Pages;

use Filament\Resources\Pages\ViewRecord;
use Modules\HumanResource\Filament\Resources\HrWorkingTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class ViewHrWorkingType extends ViewRecord
{
    protected static string $resource = HrWorkingTypeResource::class;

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
