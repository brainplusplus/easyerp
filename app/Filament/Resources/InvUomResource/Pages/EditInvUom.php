<?php

namespace App\Filament\Resources\InvUomResource\Pages;

use App\Filament\Resources\InvUomResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInvUom extends EditRecord
{
    protected static string $resource = InvUomResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
