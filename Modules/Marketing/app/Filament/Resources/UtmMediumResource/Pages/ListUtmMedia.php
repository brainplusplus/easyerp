<?php

namespace Modules\Marketing\Filament\Resources\UtmMediumResource\Pages;

use Modules\Marketing\Filament\Resources\UtmMediumResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListUtmMedia extends ListRecords
{
    protected static string $resource = UtmMediumResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
