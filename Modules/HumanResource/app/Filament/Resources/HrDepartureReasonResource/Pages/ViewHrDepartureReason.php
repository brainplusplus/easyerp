<?php

namespace Modules\HumanResource\Filament\Resources\HrDepartureReasonResource\Pages;

use Filament\Resources\Pages\ViewRecord;
use Modules\HumanResource\Filament\Resources\HrDepartureReasonResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class ViewHrDepartureReason extends ViewRecord
{
    protected static string $resource = HrDepartureReasonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('back')
                ->url(static::getResource()::getUrl()) // or you can use url(static::getResource()::getUrl())
                ->button()
                ->color('info'),
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
