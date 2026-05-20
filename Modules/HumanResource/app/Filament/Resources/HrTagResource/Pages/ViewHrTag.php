<?php

namespace Modules\HumanResource\Filament\Resources\HrTagResource\Pages;

use Filament\Resources\Pages\ViewRecord;
use Modules\HumanResource\Filament\Resources\HrTagResource;
use Filament\Actions;

class ViewHrTag extends ViewRecord
{
    protected static string $resource = HrTagResource::class;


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
