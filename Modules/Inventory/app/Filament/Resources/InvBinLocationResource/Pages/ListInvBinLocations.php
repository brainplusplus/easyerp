<?php

namespace Modules\Inventory\Filament\Resources\InvBinLocationResource\Pages;

use Modules\Inventory\Filament\Resources\InvBinLocationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInvBinLocations extends ListRecords
{
    protected static string $resource = InvBinLocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
