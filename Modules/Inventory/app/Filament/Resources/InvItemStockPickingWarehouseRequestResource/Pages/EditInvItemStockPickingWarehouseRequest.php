<?php

namespace Modules\Inventory\Filament\Resources\InvItemStockPickingWarehouseRequestResource\Pages;

use App\Filament\Forms\Components\Fieldset;
use App\Filament\Forms\Components\Hidden;
use App\Filament\Forms\Components\Placeholder;
use App\Filament\Forms\Components\Repeater;
use App\Filament\Forms\Components\TextInput;
use App\Filament\Forms\Components\Wizard;
use App\Filament\Forms\Components\Wizard\Step;
use App\Helpers\AlertHelper;
use App\Helpers\FilamentComponentHelper;
use App\Helpers\TenancyHelper;
use App\Models\Resources\ResUser;
use Carbon\Carbon;
use Modules\Inventory\Filament\Resources\InvItemStockPickingWarehouseRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Modules\Inventory\Models\InvItemStockLocation;
use Modules\Inventory\Models\InvLocation;

class EditInvItemStockPickingWarehouseRequest extends EditRecord
{
    protected static string $resource = InvItemStockPickingWarehouseRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('approve')
                ->label('Approve')
                ->color('success')
                ->icon('heroicon-o-check')
                ->visible(fn () => $this->record->step == 0) // hanya tampil kalau belum done
                ->requiresConfirmation()
                ->action(function () {
                    $this->record->update([
                        'approvalable_type' => ResUser::class,
                        'approvalable_id' => auth()->user()->id,
                        'approvalable_at' => Carbon::now(),
                        'approvalable_source_type' => 'user',
                        'step' => 1,
                        'state' => 'approved'
                    ]);
                    $this->fillForm();

                    AlertHelper::success(message: 'Warehouse Request Has been approved.');

                }),
            Actions\Action::make('picking')
                ->label('Picking')
                ->color('success')
                ->icon('heroicon-o-check')
                ->visible(fn () => $this->record->step == 1) // hanya tampil kalau belum done
                ->form(function ($record) {
                    $manifests = $record->manifests;

//                    // Satukan manifests dengan location_manifests
//                    foreach ($manifests as $idx => $manifest) {
//                        $manifests[$idx]['location_manifests'] = [];
//                        foreach ($locations as $location) {
//                            if ($location['item_id'] == $manifest['item_id']) {
//                                $manifests[$idx]['location_manifests'][] = $location;
//                            }
//                        }
//                    }

                    // generate wizard steps
//                    dd($manifests->toArray());
                    $steps = collect($manifests)
                        ->values() // reset key biar 0,1,2,...
                        ->map(function ($manifest, $index) use ($record) {
                            return Step::make("Manifest " . ($index + 1))
                                ->schema([
                                    Fieldset::make('item')->schema([
                                        TextInput::make("manifests.$index.code")
                                            ->label('Item Code')
                                            ->default(function() use ($manifest) {
                                                return $manifest['item_row']['code']."/".$manifest['item_row']['name']."/".$manifest['item_row']['serial_number'];
                                            })
                                            ->columnSpanFull()
                                            ->disabled(),

                                    ])->columns(3)->columnSpan('full'),
                                    Fieldset::make('qty')->schema([

                                        TextInput::make("manifests.$index.qty")
                                            ->label('Qty')
                                            ->default($manifest['qty'] ?? 0)
                                            ->readOnly(),

                                        TextInput::make("manifests.$index.qty_counted")
                                            ->label('Qty Counted')
                                            ->default($manifest['qty_counted'] ?? 0)
                                            ->readOnly(),
                                    ])->columns(3)->columnSpan('full'),

                                    // nested lokasi di dalam step ini
                                    Repeater::make("manifests.$index.location_manifests")
                                        ->label('Detail Lokasi')
                                        ->schema([
                                            Hidden::make('item_id')->default($manifest['item_id']),

                                            ...FilamentComponentHelper::generateSelectJsonForms(
                                                field: 'location',
                                                label: 'Location',
                                                model: TenancyHelper::addWhereCurrentCompany(
                                                    InvLocation::query()->where('type', 'internal')
                                                ),
                                                model_label: 'name',
                                                is_required: true,
                                                addWhere: function ($query, $get) use($manifest) {
                                                    $item_id     =  $manifest['item_id'];

                                                    $allAvailableLocation = InvItemStockLocation::query()
                                                        ->where('company_id', TenancyHelper::getCurrentCompany()->id)
                                                        ->where('item_id', $item_id)
                                                        ->pluck('location_id');

                                                    return $query->whereIn('id', $allAvailableLocation);
                                                }
                                            ),

                                            Placeholder::make('qty_available')
                                                ->label('Qty Available')
                                                ->content(function ($get) use($manifest) {
                                                    $location_id = $get('location_id');
                                                    $item_id     = $manifest['item_id'];

                                                    $item_stock = InvItemStockLocation::query()
                                                        ->where('company_id', TenancyHelper::getCurrentCompany()->id)
                                                        ->where('item_id', $item_id)
                                                        ->where('location_id', $location_id)
                                                        ->first();

                                                    return $item_stock['qty_free_to_use'] ?? 0;
                                                }),

                                            TextInput::make('qty')
                                                ->label('Qty')
                                                ->numeric()
                                                ->reactive()
                                                ->afterStateUpdated(function ($set, $state, $get) {
                                                    $total = collect($get('../../location_manifests'))->sum('qty');
                                                    $set('../../qty_counted', $total);
                                                })
                                                ->required(),

                                            Placeholder::make('qty_remains')
                                                ->label('Qty Remains')
                                                ->content(function ($get) use($manifest) {
                                                    $location_id = $get('location_id');
                                                    $item_id     = $manifest['item_id'];

                                                    $item_stock = InvItemStockLocation::query()
                                                        ->where('company_id', TenancyHelper::getCurrentCompany()->id)
                                                        ->where('item_id', $item_id)
                                                        ->where('location_id', $location_id)
                                                        ->first();

                                                    $qty_free_to_use = $item_stock['qty_free_to_use'] ?? 0;

                                                    return $qty_free_to_use - $get('qty');
                                                }),
                                        ])
                                        ->columns(4)
                                        ->rules([
                                            function (callable $get) use ($manifest) {
//                                                return true;
                                                return function (string $attribute, $value, $fail) use ($get, $manifest) {
                                                    $expectedQty = (int)($manifest['qty_counted'] ?? 0);
                                                    $actualQty   = collect($value)->sum('qty');
//
//                                                    if ($actualQty !== $expectedQty) {
//                                                        $fail("Total Qty ($actualQty) harus sama dengan Qty di manifest ($expectedQty).");
//                                                    }
                                                };
                                            }
                                        ]),
                                ]);
                        })->toArray();

                    return [
                        Wizard::make($steps)->skippable(),
                    ];
                })
                ->action(function ($record, array $data) {
                    $locations = [];
                    dd($data);
                }),

            Actions\Action::make('cancel')
                ->label('Cancel')
                ->color('danger')
                ->icon('heroicon-o-x-mark')
                ->visible(fn () => $this->record->step == 0)
                ->requiresConfirmation()
                ->action(function () {
                    $this->record->update(['state' => 'cancel', 'step' => -1]);
                    $this->fillForm();
                    AlertHelper::error(message: 'Warehouse Request Has been cancelled.');
                }),
        ];
    }
}
