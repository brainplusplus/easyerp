<?php

namespace Modules\Accounting\Filament\Resources\AccAssetResource\Pages;

use Modules\Accounting\Filament\Resources\AccAssetResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAccAsset extends EditRecord
{
    protected static string $resource = AccAssetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
