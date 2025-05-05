<?php

namespace App\Filament\Resources\InvItemCategoryResource\Pages;

use App\Filament\Resources\InvItemCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInvItemCategory extends EditRecord
{
    protected static string $resource = InvItemCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
