<?php

namespace Modules\Inventory\Filament\Resources\InvItemStockAdjustmentResource\Pages;

use App\Helpers\AlertHelper;
use App\Helpers\TenancyHelper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Modules\Inventory\Filament\Resources\InvItemStockAdjustmentResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Modules\Inventory\Models\InvItemStockLocation;
use Filament\Actions\Action;

class EditInvItemStockAdjustment extends EditRecord
{
    protected static string $resource = InvItemStockAdjustmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('done')
                ->label('Mark as Done')
                ->color('success')
                ->icon('heroicon-o-check')
                ->visible(fn () => $this->record->state == 'draft') // hanya tampil kalau belum done
                ->requiresConfirmation()
                ->action(function () {
                    $this->record->update(['state' => 'done']);
                    $this->fillForm();

                    AlertHelper::success(message: 'Stock Adjustment Has been updated.');

                }),

            Actions\Action::make('cancel')
                ->label('Cancel Adjustment')
                ->color('danger')
                ->icon('heroicon-o-x-mark')
                ->visible(fn () => $this->record->state == 'draft')
                ->requiresConfirmation()
                ->action(function () {
                    $this->record->update(['state' => 'cancel']);
                    $this->fillForm();
                    AlertHelper::error(message: 'Stock Adjustment has been cancelled.');
                }),
        ];
    }
/* <<<<<<<<<<<<<<  ✨ Windsurf Command ⭐ >>>>>>>>>>>>>>>> */
    /**
     * Check if the current user can edit the given record.
     *
     * @param \Illuminate\Database\Eloquent\Model $record
     * @return bool
     */
/* <<<<<<<<<<  00f7f9ca-7d6c-409e-b049-81b9db3c86e9  >>>>>>>>>>> */
    protected function getSaveFormAction(): Action
    {
        $action = parent::getSaveFormAction();
        // kalau state = draft → hide tombol
        if ($this->getRecord()->state !== 'draft') {
            return $action->visible(false);
        }

        return $action;
    }
}
