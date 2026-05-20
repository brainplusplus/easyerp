<?php

namespace Modules\Inventory\Filament\Resources\InvItemCategoryResource\Pages;

use Modules\Inventory\Filament\Resources\InvItemCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateInvItemCategory extends CreateRecord
{
    protected static string $resource = InvItemCategoryResource::class;
}
