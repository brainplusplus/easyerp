<?php

namespace Modules\Inventory\Filament\Resources\InvStockCategoryResource\Pages;

use Modules\Inventory\Filament\Resources\InvStockCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateInvStockCategory extends CreateRecord
{
    protected static string $resource = InvStockCategoryResource::class;
}
