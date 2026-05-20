<?php

namespace Modules\Inventory\Filament\Resources\InvItemStockMoveHistoryResource\Pages;

use Modules\Inventory\Filament\Resources\InvItemStockMoveHistoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInvItemStockMoveHistory extends EditRecord
{
    protected static string $resource = InvItemStockMoveHistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
