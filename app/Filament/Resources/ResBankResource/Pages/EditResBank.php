<?php

namespace App\Filament\Resources\ResBankResource\Pages;

use App\Filament\Resources\ResBankResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditResBank extends EditRecord
{
    protected static string $resource = ResBankResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
