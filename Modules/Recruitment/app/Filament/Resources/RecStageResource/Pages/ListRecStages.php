<?php

namespace Modules\Recruitment\Filament\Resources\RecStageResource\Pages;

use Modules\Recruitment\Filament\Resources\RecStageResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRecStages extends ListRecords
{
    protected static string $resource = RecStageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
