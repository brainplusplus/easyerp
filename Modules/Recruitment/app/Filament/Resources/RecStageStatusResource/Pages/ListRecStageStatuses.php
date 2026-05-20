<?php

namespace Modules\Recruitment\Filament\Resources\RecStageStatusResource\Pages;

use Modules\Recruitment\Filament\Resources\RecStageStatusResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRecStageStatuses extends ListRecords
{
    protected static string $resource = RecStageStatusResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
