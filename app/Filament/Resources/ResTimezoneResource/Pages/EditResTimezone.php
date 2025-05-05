<?php

namespace App\Filament\Resources\ResTimezoneResource\Pages;

use App\Filament\Resources\ResTimezoneResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditResTimezone extends EditRecord
{
    protected static string $resource = ResTimezoneResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
