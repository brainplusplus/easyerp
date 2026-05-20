<?php

namespace Modules\Inventory\Filament\Resources\InvItemTypeResource\Pages;

use Modules\Inventory\Filament\Resources\InvItemTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInvItemTypes extends ListRecords
{
    protected static string $resource = InvItemTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
