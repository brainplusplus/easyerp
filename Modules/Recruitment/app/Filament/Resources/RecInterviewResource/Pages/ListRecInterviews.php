<?php

namespace Modules\Recruitment\Filament\Resources\RecInterviewResource\Pages;

use Modules\Recruitment\Filament\Resources\RecInterviewResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRecInterviews extends ListRecords
{
    protected static string $resource = RecInterviewResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
