<?php

namespace App\Filament\Resources\ResBranchResource\Pages;

use App\Filament\Resources\ResBranchResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListResBranches extends ListRecords
{
    protected static string $resource = ResBranchResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
