<?php

namespace App\Filament\Resources\HrTagResource\Pages;

use App\Filament\Resources\HrTagResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditHrTag extends EditRecord
{
    protected static string $resource = HrTagResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
