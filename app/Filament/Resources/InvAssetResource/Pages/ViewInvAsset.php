<?php

namespace App\Filament\Resources\InvAssetResource\Pages;

use App\Filament\Resources\InvAssetResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewInvAsset extends ViewRecord
{
    protected static string $resource = InvAssetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
