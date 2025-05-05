<?php

namespace App\Filament\Resources\ResUserResource\Pages;

use App\Filament\Resources\ResUserResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditResUser extends EditRecord
{
    protected static string $resource = ResUserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
