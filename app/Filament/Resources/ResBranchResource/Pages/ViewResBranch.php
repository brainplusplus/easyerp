<?php

namespace App\Filament\Resources\ResBranchResource\Pages;

use App\Filament\Resources\ResBranchResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewResBranch extends ViewRecord
{
    protected static string $resource = ResBranchResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
