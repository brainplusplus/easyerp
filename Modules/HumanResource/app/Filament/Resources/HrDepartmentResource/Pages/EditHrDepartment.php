<?php

namespace Modules\HumanResource\Filament\Resources\HrDepartmentResource\Pages;

use Modules\HumanResource\Filament\Resources\HrDepartmentResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditHrDepartment extends EditRecord
{
    protected static string $resource = HrDepartmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('back')
                ->url(static::getResource()::getUrl()) // or you can use url(static::getResource()::getUrl())
                ->button()
                ->color('info'),
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        // Redirect to the view page of the updated record
        return $this->getResource()::getUrl('view', ['record' => $this->record->getKey()]);
    }
}
