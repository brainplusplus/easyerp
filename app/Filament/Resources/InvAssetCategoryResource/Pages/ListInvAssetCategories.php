<?php

namespace App\Filament\Resources\InvAssetCategoryResource\Pages;

use App\Filament\Resources\InvAssetCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInvAssetCategories extends ListRecords
{
    protected static string $resource = InvAssetCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
