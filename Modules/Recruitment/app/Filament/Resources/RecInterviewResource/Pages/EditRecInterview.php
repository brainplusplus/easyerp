<?php

namespace Modules\Recruitment\Filament\Resources\RecInterviewResource\Pages;

use Modules\Recruitment\Filament\Resources\RecInterviewResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRecInterview extends EditRecord
{
    protected static string $resource = RecInterviewResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
