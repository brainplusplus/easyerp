<?php

namespace Modules\Accounting\Filament\Resources\AccAssetCategoryResource\Pages;

use Modules\Accounting\Filament\Resources\AccAssetCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAccAssetCategory extends EditRecord
{
    protected static string $resource = AccAssetCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
