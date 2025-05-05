<?php

namespace App\Filament\Resources\HrTagResource\Pages;

use App\Filament\Resources\HrTagResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHrTags extends ListRecords
{
    protected static string $resource = HrTagResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
