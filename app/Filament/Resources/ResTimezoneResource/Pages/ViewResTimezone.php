<?php

namespace App\Filament\Resources\ResTimezoneResource\Pages;

use App\Filament\Resources\ResTimezoneResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewResTimezone extends ViewRecord
{
    protected static string $resource = ResTimezoneResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
