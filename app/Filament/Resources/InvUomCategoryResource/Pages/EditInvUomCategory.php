<?php

namespace App\Filament\Resources\InvUomCategoryResource\Pages;

use App\Filament\Resources\InvUomCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInvUomCategory extends EditRecord
{
    protected static string $resource = InvUomCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
