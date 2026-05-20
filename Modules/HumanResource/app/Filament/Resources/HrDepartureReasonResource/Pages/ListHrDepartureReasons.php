<?php

namespace Modules\HumanResource\Filament\Resources\HrDepartureReasonResource\Pages;

use Modules\HumanResource\Filament\Resources\HrDepartureReasonResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHrDepartureReasons extends ListRecords
{
    protected static string $resource = HrDepartureReasonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
