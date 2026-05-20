<?php

namespace Modules\Marketing\Filament\Resources\UtmSourceResource\Pages;

use Modules\Marketing\Filament\Resources\UtmSourceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListUtmSources extends ListRecords
{
    protected static string $resource = UtmSourceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
