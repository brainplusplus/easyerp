<?php

namespace Modules\Recruitment\Filament\Resources\RecApplicationResource\Pages;

use Modules\Recruitment\Filament\Resources\RecApplicationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRecApplications extends ListRecords
{
    protected static string $resource = RecApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
//            Actions\CreateAction::make(),
        ];
    }
}
