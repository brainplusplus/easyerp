<?php

namespace App\Filament\Resources\ResTableResource\Pages;

use App\Filament\Resources\ResTableResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListResTables extends ListRecords
{
    protected static string $resource = ResTableResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
