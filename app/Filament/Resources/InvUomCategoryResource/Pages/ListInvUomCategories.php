<?php

namespace App\Filament\Resources\InvUomCategoryResource\Pages;

use App\Filament\Resources\InvUomCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInvUomCategories extends ListRecords
{
    protected static string $resource = InvUomCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
