<?php

namespace Modules\Purchasing\Filament\Resources\PchRequestResource\Pages;

use Modules\Purchasing\Filament\Resources\PchRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPchRequest extends EditRecord
{
    protected static string $resource = PchRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
