<?php

namespace App\Filament\Resources\ResBranchResource\Pages;

use App\Filament\Resources\ResBranchResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditResBranch extends EditRecord
{
    protected static string $resource = ResBranchResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
