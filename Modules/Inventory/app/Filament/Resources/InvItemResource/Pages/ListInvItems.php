<?php

namespace Modules\Inventory\Filament\Resources\InvItemResource\Pages;

use Modules\Inventory\Filament\Resources\InvItemResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInvItems extends ListRecords
{
    protected static string $resource = InvItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
