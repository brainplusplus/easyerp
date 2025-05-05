<?php

namespace App\Filament\Resources\HrContractTypeResource\Pages;

use App\Filament\Resources\HrContractTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditHrContractType extends EditRecord
{
    protected static string $resource = HrContractTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
