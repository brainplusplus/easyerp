<?php

namespace Modules\Inventory\Filament\Resources\InvItemStockLocationResource\Pages;

use Modules\Inventory\Filament\Resources\InvItemStockLocationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInvItemStockLocation extends EditRecord
{
    protected static string $resource = InvItemStockLocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
