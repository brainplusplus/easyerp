<?php

namespace Modules\HumanResource\Filament\Resources\HrTagResource\Pages;

use Modules\HumanResource\Filament\Resources\HrTagResource;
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
