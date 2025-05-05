<?php

namespace App\Filament\Resources\InvUomResource\Pages;

use App\Filament\Resources\InvUomResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInvUoms extends ListRecords
{
    protected static string $resource = InvUomResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
