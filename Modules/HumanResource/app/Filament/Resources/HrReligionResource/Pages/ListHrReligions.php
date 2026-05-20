<?php

namespace Modules\HumanResource\Filament\Resources\HrReligionResource\Pages;

use Modules\HumanResource\Filament\Resources\HrReligionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHrReligions extends ListRecords
{
    protected static string $resource = HrReligionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
