<?php

namespace Modules\HumanResource\Filament\Resources\HrMaritalStatusResource\Pages;

use Modules\HumanResource\Filament\Resources\HrMaritalStatusResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHrMaritalStatuses extends ListRecords
{
    protected static string $resource = HrMaritalStatusResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
