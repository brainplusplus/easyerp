<?php

namespace App\Filament\Resources\ResSessionResource\Pages;

use App\Filament\Resources\ResSessionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListResSessions extends ListRecords
{
    protected static string $resource = ResSessionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
