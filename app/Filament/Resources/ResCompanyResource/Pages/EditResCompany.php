<?php

namespace App\Filament\Resources\ResCompanyResource\Pages;

use App\Filament\Resources\ResCompanyResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditResCompany extends EditRecord
{
    protected static string $resource = ResCompanyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
