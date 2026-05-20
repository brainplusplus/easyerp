<?php

namespace Modules\Recruitment\Filament\Resources\RecStageStatusResource\Pages;

use Filament\Resources\Pages\ViewRecord;
use Modules\Recruitment\Filament\Resources\RecStageStatusResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class ViewRecStageStatus extends ViewRecord
{
    protected static string $resource = RecStageStatusResource::class;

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
