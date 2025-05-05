<?php

namespace App\Filament\Resources\InvItemCategoryResource\Pages;

use App\Filament\Resources\InvItemCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInvItemCategories extends ListRecords
{
    protected static string $resource = InvItemCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
