<?php

namespace Modules\Inventory\Filament\Resources\InvItemStockScrapResource\Pages;

use Modules\Inventory\Filament\Resources\InvItemStockScrapResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInvItemStockScraps extends ListRecords
{
    protected static string $resource = InvItemStockScrapResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
