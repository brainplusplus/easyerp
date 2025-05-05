<?php

namespace App\Filament\Resources\InvItemResource\Pages;

use App\Filament\Resources\InvItemResource;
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
