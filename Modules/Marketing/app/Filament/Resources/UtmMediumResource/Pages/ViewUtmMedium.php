<?php

namespace Modules\Marketing\Filament\Resources\UtmMediumResource\Pages;

use Filament\Resources\Pages\ViewRecord;
use Modules\Marketing\Filament\Resources\UtmMediumResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class ViewUtmMedium extends ViewRecord
{
    protected static string $resource = UtmMediumResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
