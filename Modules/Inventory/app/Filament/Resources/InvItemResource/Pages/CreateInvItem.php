<?php

namespace Modules\Inventory\Filament\Resources\InvItemResource\Pages;

use Modules\Inventory\Filament\Resources\InvItemResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateInvItem extends CreateRecord
{
    protected static string $resource = InvItemResource::class;
}
