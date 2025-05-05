<?php

namespace App\Filament\Resources\InvAssetResource\Pages;

use App\Filament\Resources\InvAssetResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInvAssets extends ListRecords
{
    protected static string $resource = InvAssetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
