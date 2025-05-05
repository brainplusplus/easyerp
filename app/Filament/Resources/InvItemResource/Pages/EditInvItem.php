<?php

namespace App\Filament\Resources\InvItemResource\Pages;

use App\Filament\Resources\InvItemResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInvItem extends EditRecord
{
    protected static string $resource = InvItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
