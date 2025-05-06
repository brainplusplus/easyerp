<?php

namespace App\Filament\Resources\ResCompanyResource\Pages;

use App\Filament\Resources\ResCompanyResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewResCompany extends ViewRecord
{
    protected static string $resource = ResCompanyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
