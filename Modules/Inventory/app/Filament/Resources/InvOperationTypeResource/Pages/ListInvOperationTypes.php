<?php

namespace Modules\Inventory\Filament\Resources\InvOperationTypeResource\Pages;

use Modules\Inventory\Filament\Resources\InvOperationTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInvOperationTypes extends ListRecords
{
    protected static string $resource = InvOperationTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
