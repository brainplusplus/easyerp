<?php

namespace Modules\Inventory\Filament\Resources\InvItemStockScrapResource\Pages;

use App\Helpers\AlertHelper;
use App\Helpers\TenancyHelper;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Modules\Inventory\Filament\Resources\InvItemStockScrapResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\DB;
use Modules\Inventory\Models\InvItemStockLocation;

class EditInvItemStockScrap extends EditRecord
{
    protected static string $resource = InvItemStockScrapResource::class;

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

                    AlertHelper::success(message: 'Stock Scrap Has been updated.');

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
                    AlertHelper::error(message: 'Stock Scrap has been cancelled.');
                }),
        ];
    }
    protected function getHeaderActions2(): array
    {
        return [
            Actions\Action::make('done')
                ->label('Mark as Done')
                ->color('success')
                ->icon('heroicon-o-check')
                ->visible(fn () => $this->record->state == 'draft') // hanya tampil kalau belum done
                ->requiresConfirmation()
                ->action(function () {
                    AlertHelper::success('Test');


                    $company = TenancyHelper::getCurrentCompany();
                    $item_id = $this->record->item_id;
                    $location_id = $this->record->location_id;
                    $qty = $this->record->qty;
                    // Mulai transaksi untuk konsistensi & locking
                    DB::beginTransaction();
                    try {
                        // Mengambil model Stock dengan lockForUpdate (Eloquent)
                        $stockLocation = InvItemStockLocation::where('company_id', $company->id)
                            ->where('item_id', $item_id)
                            ->where('location_id', $location_id)
                            ->lockForUpdate()
                            ->first();
                        if (!$stockLocation) {
                            DB::rollBack();
                            AlertHelper::error('Stok belum di inputkan (tidak ada)');
                            return;
                        }

                        if ($qty > $stockLocation->qty_on_hand) {
                            DB::rollBack();
                            AlertHelper::error("Stock tersedia hanya {$stockLocation->qty_on_hand}. Permintaan Scrap sebesar {$qty} tidak bisa dilakukan perubahan.");
                            return;
                        }

                        $this->record->update(['state' => 'done']);

                        DB::commit();
                        AlertHelper::success('Permintaan Scrap berhasil ditandai Done.');
                        // refresh record di page
//                        $this->redirect($this->getResource()::getUrl('edit', ['record' => $this->record->getKey()]));
                    } catch (\Throwable $e) {
                        DB::rollBack();
                        AlertHelper::error( "Gagal memproses. Karena : {$e->getMessage()}");
                    }
                }),

            Actions\Action::make('cancel')
                ->label('Cancel Scrap')
                ->color('danger')
                ->icon('heroicon-o-x-mark')
                ->visible(fn () => $this->record->state == 'draft')
                ->requiresConfirmation()
                ->action(function () {
                    $this->record->update(['state' => 'cancel']);
                    AlertHelper::success( 'Order has been cancelled.');
                }),

            Actions\Action::make('test')
                ->label('Test Scrap')
                ->color('danger')
                ->icon('heroicon-o-x-mark')
                ->visible(fn () => $this->record->state == 'draft')
                ->requiresConfirmation()
                ->action(function () {
                    AlertHelper::success('Test');

                }),

        ];
    }
    protected function canEdit(): bool
    {
        return $this->record && !in_array($this->record->state, ['done', 'cancel']);
    }
}
