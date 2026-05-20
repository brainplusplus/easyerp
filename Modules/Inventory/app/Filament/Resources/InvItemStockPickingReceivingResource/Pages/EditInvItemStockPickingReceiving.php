<?php

namespace Modules\Inventory\Filament\Resources\InvItemStockPickingReceivingResource\Pages;

use Modules\Inventory\Filament\Resources\InvItemStockPickingReceivingResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInvItemStockPickingReceiving extends EditRecord
{
    protected static string $resource = InvItemStockPickingReceivingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('ubahStatus')
                ->label('Change State')
                ->icon('heroicon-o-pencil-square')
                ->form([
                    \Filament\Forms\Components\Select::make('state')
                        ->label('New State')
                        ->options([
                            'cancel' => 'Cancel',
                            'waiting' => 'Waiting',
                            'ready' => 'Ready',
                            'delivery' => 'Delivery',
                            'done' => 'Done',
                        ])
                        ->required(),
                ])
                ->action(function (array $data) {
                    $this->record->update([
                        'state' => $data['state'],
                    ]);

                    \Filament\Notifications\Notification::make()
                        ->title('Success Change State')
                        ->success()
                        ->send();
                }),
        ];
    }
}
