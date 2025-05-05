<?php

namespace App\Filament\Resources\ResTableResource\Pages;

use App\Filament\Resources\ResTableResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditResTable extends EditRecord
{
    protected static string $resource = ResTableResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
