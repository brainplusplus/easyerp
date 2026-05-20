<?php

namespace Modules\Recruitment\Filament\Resources\RecStageResource\Pages;

use Filament\Resources\Pages\ViewRecord;
use Modules\Recruitment\Filament\Resources\RecStageResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class ViewRecStage extends ViewRecord
{
    protected static string $resource = RecStageResource::class;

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
