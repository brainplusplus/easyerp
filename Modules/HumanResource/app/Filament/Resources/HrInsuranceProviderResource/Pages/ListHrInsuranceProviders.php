<?php

namespace Modules\HumanResource\Filament\Resources\HrInsuranceProviderResource\Pages;

use Modules\HumanResource\Filament\Resources\HrInsuranceProviderResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHrInsuranceProviders extends ListRecords
{
    protected static string $resource = HrInsuranceProviderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
