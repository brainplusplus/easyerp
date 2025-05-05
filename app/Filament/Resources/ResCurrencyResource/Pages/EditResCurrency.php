<?php

namespace App\Filament\Resources\ResCurrencyResource\Pages;

use App\Filament\Resources\ResCurrencyResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditResCurrency extends EditRecord
{
    protected static string $resource = ResCurrencyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
