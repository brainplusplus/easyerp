<?php

namespace Modules\Inventory\Filament\Resources\InvItemStockPickingIssuingResource\Pages;

use Modules\Inventory\Filament\Resources\InvItemStockPickingIssuingResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Modules\Inventory\Models\InvItemStockPicking;

class EditInvItemStockPickingIssuing extends EditRecord
{
    protected static string $resource = InvItemStockPickingIssuingResource::class;

//    public ?InvItemStockPicking $picking = null;
//
//    public function mount($record): void
//    {
//        $this->picking = InvItemStockPicking::findOrFail($record);
//    }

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
