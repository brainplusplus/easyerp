<?php

namespace App\Filament\Resources\ResLocationResource\Pages;

use App\Filament\Resources\ResLocationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditResLocation extends EditRecord
{
    protected static string $resource = ResLocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
