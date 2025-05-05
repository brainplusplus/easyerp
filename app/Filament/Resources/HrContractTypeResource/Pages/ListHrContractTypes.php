<?php

namespace App\Filament\Resources\HrContractTypeResource\Pages;

use App\Filament\Resources\HrContractTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHrContractTypes extends ListRecords
{
    protected static string $resource = HrContractTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
