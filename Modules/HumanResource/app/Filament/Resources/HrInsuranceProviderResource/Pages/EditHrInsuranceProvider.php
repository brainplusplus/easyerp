<?php

namespace Modules\HumanResource\Filament\Resources\HrInsuranceProviderResource\Pages;

use Modules\HumanResource\Filament\Resources\HrInsuranceProviderResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditHrInsuranceProvider extends EditRecord
{
    protected static string $resource = HrInsuranceProviderResource::class;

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
