<?php

namespace Modules\Inventory\Filament\Resources;

use App\Filament\Forms\Components\Fieldset;
use App\Filament\Forms\Components\Placeholder;
use App\Filament\Forms\Components\Repeater;
use App\Filament\Forms\Components\Select;
use App\Filament\Forms\Components\Textarea;
use App\Filament\Forms\Components\TextInput;
use App\Filament\Forms\Components\Toggle;
use App\Helpers\FilamentComponentHelper;
use App\Helpers\TenancyHelper;
use Modules\Inventory\Filament\Resources\InvItemStockAdjustmentResource\Pages;
use Modules\Inventory\Filament\Resources\InvItemStockAdjustmentResource\RelationManagers;
use Modules\Inventory\Models\InvItem;
use Modules\Inventory\Models\InvItemStock;
use Modules\Inventory\Models\InvItemStockAdjustment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Modules\Inventory\Models\InvItemStockLocation;
use Modules\Inventory\Models\InvLocation;
use Modules\Inventory\Models\InvWarehouse;

class InvItemStockAdjustmentResource extends Resource
{
    protected static ?string $model = InvItemStockAdjustment::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?int $navigationSort = 1;

    protected static ?string $label = 'Stock Adjustment';

    protected static ?string $navigationLabel = 'Stock Adjustment';

    protected static ?string $navigationGroup = 'Adjustment';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('code')->readOnly()->visible(function ($get) {
                    return $get('id') != null;
                }),
                Placeholder::make('state')
                    ->label('State')
                    ->content(function ($get) {
                        return $get('state');
                    })
                    ->visible(fn($get) => filled($get('state')))
                    ->reactive(),
                TextInput::make('name'),
                ...FilamentComponentHelper::generateSelectJsonForms(field: 'warehouse', label: 'Source Warehouse', model: TenancyHelper::addWhereCurrentCompany(InvWarehouse::class), model_label: 'name',
                    callbackSelect: function (Select $select, $get) {

                    },
                ),
                Textarea::make('notes')->columnSpanFull(),
                Repeater::make('details')
                    ->relationship('details')
                    ->columnSpanFull()
                    ->schema([
                        Fieldset::make('Item & Location')->schema([
                            Toggle::make('is_update_existing')->reactive()->default(false),
                            ...FilamentComponentHelper::generateSelectJsonForms(field: 'item', label: 'Item', model: TenancyHelper::addWhereCurrentCompany(InvItem::class), model_label: 'name', model_label_formula: '{{code}} / {{name}} / {{serial_number}} / {{item_alternative_row->>\'name\'}}', is_required: true, jsonType: 'full',
                                callbackAfterStateHydrated: function ($state, $get, $set) {
                                    $item = InvItem::find($state);
                                    if ($item) {
                                        $set('uom_id', $item->uom_id);
                                        $set('uom_row', $item->uom_row);
                                    }
                                },
                                callbackAfterStateUpdated: function ($state, $get, $set) {
                                    $item = InvItem::find($state);
                                    if ($item) {
                                        $set('uom_id', $item->uom_id);
                                        $set('uom_row', $item->uom_row);
                                    }
                                }
                            ),
                            ...FilamentComponentHelper::generateSelectJsonForms(field: 'location', label: 'Location', model: TenancyHelper::addWhereCurrentCompany(InvLocation::query()->where('type', 'internal')), model_label: 'complete_name', is_required: true,
                                addWhere: function ($query, $get) {
                                    $company = TenancyHelper::getCurrentCompany();
                                    $isUpdateExisting = $get('is_update_existing');
                                    if(!$isUpdateExisting) {
                                        $warehouseId = $get('../../warehouse_id');
                                        if ($warehouseId) {
                                            return $query->where('warehouse_id', $warehouseId);
                                        }
                                    } else{
                                        $warehouseId = $get('../../warehouse_id');
                                        $itemId = $get('item_id');
                                        if ($warehouseId && $itemId) {
                                            $locationIds = InvItemStockLocation::where('company_id', $company->id)
                                                ->where('item_id', $itemId)
                                                ->where('warehouse_id', $warehouseId)->pluck('location_id');
                                            return $query
                                                ->whereIn('id', $locationIds)
                                                ->where('warehouse_id', $warehouseId);
                                        }
                                    }
                                    return $query;
                                },
                                callbackAfterStateHydrated: function ($state, $get, $set) {
                                    $location = InvLocation::find($state);
                                    if ($location) {
                                        $set('warehouse_id', $location->warehouse_id);
                                        $set('warehouse_row', $location->warehouse_row);

                                        $warehouse = InvWarehouse::find($location->warehouse_id);
                                        if ($warehouse) {
                                            $set('branch_id', $warehouse->branch_id);
                                            $set('branch_row', $warehouse->branch_row);
                                        }
                                    }
                                    $itemId = $get('item_id');
                                    $item = InvItem::find($itemId);
                                    if ($item && $location) {
                                        $existing = InvItemStockLocation::where('item_id', $itemId)
                                            ->where('location_id', $location->id)
                                            ->first();

//                            if ($existing) {
//                                $set('qty', $existing->qty_on_hand);
//                            } else {
//                                $set('qty', 0); // atau null sesuai kebutuhan
//                            }
                                        $set('qty_on_hand', $existing?->qty_on_hand ?? 0);
                                    }
                                },
                                callbackAfterStateUpdated: function ($state, $get, $set) {
                                    $location = InvLocation::find($state);
                                    if ($location) {
                                        $set('warehouse_id', $location->warehouse_id);
                                        $set('warehouse_row', $location->warehouse_row);

                                        $warehouse = InvWarehouse::find($location->warehouse_id);
                                        if ($warehouse) {
                                            $set('branch_id', $warehouse->branch_id);
                                            $set('branch_row', $warehouse->branch_row);
                                        }
                                    }
                                    $itemId = $get('item_id');
                                    $item = InvItem::find($itemId);
                                    if ($item && $location) {
                                        $existing = InvItemStockLocation::where('item_id', $itemId)
                                            ->where('location_id', $location->id)
                                            ->first();

//                            if ($existing) {
//                                $set('qty', $existing->qty_on_hand);
//                            } else {
//                                $set('qty', 0); // atau null sesuai kebutuhan
//                            }
                                        $set('qty_on_hand', $existing?->qty_on_hand ?? 0);
                                    }
                                }
                            ),
                        ])->columns(3),
                        Fieldset::make('Qty')->schema([
                            Forms\Components\TextInput::make('qty_on_hand')
                                ->label('SOH (Stock On Hand)')
                                ->readOnly()
                                ->default(0)
                                ->reactive(),

                            Forms\Components\TextInput::make('qty')
                                ->reactive()
                                ->minValue(0)
                                ->numeric()->default(0),

                            Placeholder::make('difference_display')
                                ->label('Difference')
                                ->content(function ($get) {
                                    $current = $get('qty_on_hand') ?? 0;
                                    $adjusted = $get('qty') ?? 0;
                                    $diff = $adjusted - $current;

                                    return $diff > 0
                                        ? "+{$diff} (Addition)"
                                        : ($diff < 0
                                            ? "{$diff} (Reduction)"
                                            : "0 (No Change)");
                                })
                                ->visible(fn($get) => filled($get('qty')))
                                ->reactive(),
                            Forms\Components\Textarea::make('notes')
                                ->reactive(),
                            Placeholder::make('existing_info')
                                ->label('Status')
                                ->content(function ($get) {
                                    $itemId = $get('item_id');
                                    $locationId = $get('location_id');

                                    if (!$itemId || !$locationId) {
                                        return 'Silakan pilih item dan lokasi terlebih dahulu.';
                                    }

                                    $exists = InvItemStockLocation::where('item_id', $itemId)
                                        ->where('location_id', $locationId)
                                        ->exists();

                                    return $exists
                                        ? '✅ Data stok untuk item dan lokasi ini SUDAH ADA. Form ini akan memperbarui data.'
                                        : '🆕 Belum ada data stok untuk kombinasi ini. Form akan membuat data baru.';
                                })
                                ->reactive()
                                ->visible(fn($livewire, $get) => ($livewire instanceof \Filament\Resources\Pages\CreateRecord || $get('../../state') == 'draft') && $get('item_id') && $get('location_id')),


                        ])
                            ->columns(5)
                    ])
                    ->minItems(1)
                    ->required()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code'),
                Tables\Columns\TextColumn::make('name'),
                Tables\Columns\TextColumn::make('warehouse_row.name')
                    ->searchable(condition: [">'name'"])
                    ->label('Warehouse'),
                Tables\Columns\TextColumn::make('notes'),
                Tables\Columns\TextColumn::make('state'),
//                Tables\Columns\TextColumn::make('item_row.code')
//                    ->searchable(condition: [">'code'"])
//                    ->label('Item RN'),
//                Tables\Columns\TextColumn::make('item_row.name')
//                    ->searchable(condition: [">'name'"])
//                    ->label('Item Name'),
//                Tables\Columns\TextColumn::make('item_row.serial_number')
//                    ->searchable(condition: [">'serial_number'"])
//                    ->label('Item Part Number/Serial Number'),
//                Tables\Columns\TextColumn::make('item_row.item_type_row.name')
//                    ->searchable(
//                        query: function (\Illuminate\Database\Eloquent\Builder $query, string $search) {
//                            $query->whereRaw(
//                                "item_row->'item_type_row'->>'name' ILIKE ?",
//                                ["%{$search}%"]
//                            );
//                        }
//                    )
//                    ->label('Item Type'),
//                Tables\Columns\TextColumn::make('item_row.item_alternative_row.name')
//                    ->searchable(
//                        query: function (\Illuminate\Database\Eloquent\Builder $query, string $search) {
//                            $query->whereRaw(
//                                "item_row->'item_alternative_row'->>'name' ILIKE ?",
//                                ["%{$search}%"]
//                            );
//                        }
//                    )
//                    ->label('EGI Unit'),
//                Tables\Columns\TextColumn::make('qty')->numeric(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInvItemStockAdjustments::route('/'),
            'create' => Pages\CreateInvItemStockAdjustment::route('/create'),
            'edit' => Pages\EditInvItemStockAdjustment::route('/{record}/edit'),
        ];
    }
}
