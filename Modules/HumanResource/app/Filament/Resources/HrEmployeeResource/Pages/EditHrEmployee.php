<?php

namespace Modules\HumanResource\Filament\Resources\HrEmployeeResource\Pages;

use Modules\HumanResource\Filament\Resources\HrEmployeeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditHrEmployee extends EditRecord
{
    protected static string $resource = HrEmployeeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
    protected function beforeSave(): void
    {
//        dd($this->data);
    }
}
