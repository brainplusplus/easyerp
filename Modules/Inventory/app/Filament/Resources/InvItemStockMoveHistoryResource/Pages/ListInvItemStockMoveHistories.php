<?php

namespace Modules\Inventory\Filament\Resources\InvItemStockMoveHistoryResource\Pages;

use Modules\Inventory\Filament\Resources\InvItemStockMoveHistoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInvItemStockMoveHistories extends ListRecords
{
    protected static string $resource = InvItemStockMoveHistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
