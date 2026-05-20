<?php

namespace Modules\Inventory\Filament\Resources\InvItemLotResource\Pages;

use Modules\Inventory\Filament\Resources\InvItemLotResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInvItemLots extends ListRecords
{
    protected static string $resource = InvItemLotResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
