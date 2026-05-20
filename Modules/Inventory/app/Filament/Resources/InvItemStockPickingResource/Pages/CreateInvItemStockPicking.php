<?php

namespace Modules\Inventory\Filament\Resources\InvItemStockPickingResource\Pages;

use Modules\Inventory\Filament\Resources\InvItemStockPickingResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateInvItemStockPicking extends CreateRecord
{
    protected static string $resource = InvItemStockPickingResource::class;
}
