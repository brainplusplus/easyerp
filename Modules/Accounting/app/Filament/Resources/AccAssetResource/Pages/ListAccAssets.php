<?php

namespace Modules\Accounting\Filament\Resources\AccAssetResource\Pages;

use Modules\Accounting\Filament\Resources\AccAssetResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAccAssets extends ListRecords
{
    protected static string $resource = AccAssetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
