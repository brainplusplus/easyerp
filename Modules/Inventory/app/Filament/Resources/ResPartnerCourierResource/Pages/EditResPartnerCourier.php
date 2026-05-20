<?php

namespace Modules\Inventory\Filament\Resources\ResPartnerCourierResource\Pages;

use Modules\Inventory\Filament\Resources\ResPartnerCourierResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditResPartnerCourier extends EditRecord
{
    protected static string $resource = ResPartnerCourierResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
