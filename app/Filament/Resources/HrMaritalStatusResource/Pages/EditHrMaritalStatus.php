<?php

namespace App\Filament\Resources\HrMaritalStatusResource\Pages;

use App\Filament\Resources\HrMaritalStatusResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditHrMaritalStatus extends EditRecord
{
    protected static string $resource = HrMaritalStatusResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
