<?php

namespace App\Filament\Resources\InvItemResource\Pages;

use App\Filament\Resources\InvItemResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewInvItem extends ViewRecord
{
    protected static string $resource = InvItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
