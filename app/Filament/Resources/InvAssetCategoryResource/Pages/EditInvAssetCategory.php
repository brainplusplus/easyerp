<?php

namespace App\Filament\Resources\InvAssetCategoryResource\Pages;

use App\Filament\Resources\InvAssetCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInvAssetCategory extends EditRecord
{
    protected static string $resource = InvAssetCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
