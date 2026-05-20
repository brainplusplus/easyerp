<?php

namespace Modules\Accounting\Filament\Resources\AccAssetCategoryResource\Pages;

use Modules\Accounting\Filament\Resources\AccAssetCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAccAssetCategories extends ListRecords
{
    protected static string $resource = AccAssetCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
