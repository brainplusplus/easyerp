<?php

namespace Modules\HumanResource\Filament\Resources\HrEmployeeResource\Pages;

use Modules\HumanResource\Filament\Resources\HrEmployeeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHrEmployees extends ListRecords
{
    protected static string $resource = HrEmployeeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
