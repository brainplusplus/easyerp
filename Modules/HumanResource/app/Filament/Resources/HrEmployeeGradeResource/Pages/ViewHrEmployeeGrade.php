<?php

namespace Modules\HumanResource\Filament\Resources\HrEmployeeGradeResource\Pages;

use Filament\Resources\Pages\ViewRecord;
use Modules\HumanResource\Filament\Resources\HrEmployeeGradeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class ViewHrEmployeeGrade extends ViewRecord
{
    protected static string $resource = HrEmployeeGradeResource::class;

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
