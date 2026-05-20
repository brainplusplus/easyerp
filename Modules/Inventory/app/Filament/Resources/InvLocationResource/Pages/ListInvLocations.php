<?php

namespace Modules\Inventory\Filament\Resources\InvLocationResource\Pages;

use Modules\Inventory\Filament\Resources\InvLocationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInvLocations extends ListRecords
{
    protected static string $resource = InvLocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
