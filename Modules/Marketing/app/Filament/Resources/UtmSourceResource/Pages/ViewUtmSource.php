<?php

namespace Modules\Marketing\Filament\Resources\UtmSourceResource\Pages;

use Filament\Resources\Pages\ViewRecord;
use Modules\Marketing\Filament\Resources\UtmSourceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class ViewUtmSource extends ViewRecord
{
    protected static string $resource = UtmSourceResource::class;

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
