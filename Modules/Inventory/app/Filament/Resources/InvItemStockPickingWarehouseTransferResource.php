<?php

namespace Modules\Inventory\Filament\Resources;

use App\Filament\Forms\Components\Fieldset;
use App\Filament\Forms\Components\Hidden;
use App\Filament\Forms\Components\Placeholder;
use App\Filament\Forms\Components\Radio;
use App\Filament\Forms\Components\Repeater;
use App\Filament\Forms\Components\Select;
use App\Filament\Forms\Components\TextInput;
use App\Helpers\FilamentComponentHelper;
use App\Helpers\TenancyHelper;
use App\Models\Resources\ResUser;
use Filament\Notifications\Notification;
use Icetalker\FilamentTableRepeater\Forms\Components\TableRepeater;
use Illuminate\Support\HtmlString;
use Modules\HumanResource\Models\HrEmployee;
use Modules\Inventory\Filament\Resources\InvItemStockPickingWarehouseTransferResource\Pages;
use Modules\Inventory\Filament\Resources\InvItemStockPickingWarehouseTransferResource\RelationManagers;
use Modules\Inventory\Models\InvItem;
use Modules\Inventory\Models\InvItemStock;
use Modules\Inventory\Models\InvItemStockPicking;
use Modules\Inventory\Models\InvItemStockPickingWarehouseTransfer;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Modules\Inventory\Models\InvLocation;
use Modules\Inventory\Models\InvUom;
use Modules\Inventory\Models\InvWarehouse;

class InvItemStockPickingWarehouseTransferResource extends Resource
{
    protected static ?string $model = InvItemStockPicking::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?int $navigationSort = 2;

    protected static ?string $label = 'Warehouse Transfer';

    protected static ?string $navigationLabel = 'Warehouse Transfer';

    protected static ?string $navigationGroup = 'Request Transfers';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // HEADER
                Forms\Components\Group::make([
                    Forms\Components\TextInput::make('code')->readOnly(),
                    Forms\Components\Hidden::make('type')->default('internal'),
                    Forms\Components\Hidden::make('sub_type')->default('warehouse_request'),
                    Hidden::make('sub_state')->default('ok'),
                    Hidden::make('step')->default(0)->reactive(),
                    Radio::make('purpose_type')
                        ->label('Purpose')
                        ->reactive()
                        ->required()
                        ->inline()
                        ->default('usage')
                        ->options([
                            'usage' => 'Usage',
                            'repair' => 'Repair',
                            'production' => 'Production',
                        ])
                        ->afterStateUpdated(function ($state, $get, callable $set) {

                        }),
                    Forms\Components\DateTimePicker::make('schedule_datetime'),
                    Fieldset::make('recipient')->label('Requester')->schema([
                        Forms\Components\Select::make('requestable_source_type')
                            ->label('Recipient Type')
                            ->options([
                                'user' => 'User',
                                'employee' => 'Employee',
                            ])
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                if (empty($state)) {
                                    $set('requestable_type', null);
                                    $set('requestable_id', null);
                                } elseif ($state == 'user') {
                                    $set('requestable_type', ResUser::class);
                                    $set('requestable_id', null);
                                } elseif ($state == 'employee') {
                                    $set('requestable_type', HrEmployee::class);
                                    $set('requestable_id', null);
                                } else {
//                                $set('requestable_type', InvItemStockPicking::class);
//                                $set('requestable_id', null);
                                }
                            }),
                        Forms\Components\Select::make('requestable_id')
                            ->label('Requester')
                            ->searchable()
                            ->options(function ($get) {
                                $company = TenancyHelper::getCurrentCompany();
                                return match ($get('requestable_source_type')) {
                                    'user' => ResUser::query()
                                        ->where('company_id', $company->id)
                                        ->pluck('email', 'id'),
                                    'employee' => HrEmployee::query()
                                        ->where('company_id', $company->id)
                                        ->pluck('name', 'id'),
                                    default => [],
                                };
                            })
                            ->hidden(function ($get) {
                                return empty($get('requestable_source_type'));
                            })
                            ->reactive(),
                    ]),
                    Forms\Components\TextInput::make('documentable_no')
                        ->label('Document Reference No'),
                    FilamentComponentHelper::generateFileUploadImageAndPdf([
                        'id' => 'documentable_url',
                        'label' => 'Document File',
                        'placeholder' => '',
                        'prefix' => 'document',
                        'folder' => 'document/inv/item_picking',
                        'required' => false,
                        'min_size' => 0,
                        'max_size' => 1024 * 5, // 10Mb
                    ]),
                    Fieldset::make('Warehose & Location')->schema([
                        ...FilamentComponentHelper::generateSelectJsonForms(field: 'warehouse', label: 'Source Warehouse', model: TenancyHelper::addWhereCurrentCompany(InvWarehouse::class), model_label: 'name',
                            callbackSelect: function (Select $select, $get) {

                            },
                        ),
                        ...FilamentComponentHelper::generateSelectJsonForms(field: 'location', label: 'Source Location', model: TenancyHelper::addWhereCurrentCompany(InvLocation::class), model_label: 'name', is_required: false,
                            addWhere: function (Builder $query, $get) {
                                $company = TenancyHelper::getCurrentCompany();
                                $warehouseId = $get('warehouse_id');
                                return $query
                                    ->where('company_id', $company->id)
                                    ->where('type', 'internal')
                                    ->where('warehouse_id', $warehouseId);
                            },
                            callbackSelect: function (Select $select, $get) {

                            },
                        ),
                        ...FilamentComponentHelper::generateSelectJsonForms(field: 'destination_warehouse', label: 'Destination Warehouse', model: TenancyHelper::addWhereCurrentCompany(InvWarehouse::class), model_label: 'name', is_required: false,
                            callbackSelect: function (Select $select, $get) {
                                $select->disabled(function ($get) {
                                    return $get('pickingable_source_type') == "vendor";
                                });
                            },
                        ),
                        ...FilamentComponentHelper::generateSelectJsonForms(field: 'destination_location', label: 'Destination Location', model: TenancyHelper::addWhereCurrentCompany(InvLocation::class), model_label: 'name', is_required: false,
                            addWhere: function (Builder $query, $get) {
                                $company = TenancyHelper::getCurrentCompany();
                                $warehouseId = $get('destination_warehouse_id');
                                return $query
                                    ->where('company_id', $company->id)
                                    ->where('type', 'internal')
                                    ->where('warehouse_id', $warehouseId);
                            },
                            callbackSelect: function (Select $select, $get) {
                                $select->disabled(function ($get) {
                                    return $get('pickingable_source_type') == "vendor";
                                });
                            },
                        ),
                    ]),
                    Forms\Components\Textarea::make('note')->columnSpanFull(),
                ])->columns(2),

                // DETAIL
                Repeater::make('manifests')
                    ->label('List Of Items')
                    ->relationship('manifests')
                    ->schema([
                        ...FilamentComponentHelper::generateSelectJsonForms(field: 'item', label: 'Item', model: TenancyHelper::addWhereCurrentCompany(InvItem::class), model_label: 'name', model_label_formula: '{{code}} / {{name}} / {{serial_number}} / {{item_alternative_row->>\'name\'}}', is_required: true, jsonType: 'full',
                            callbackAfterStateUpdated: function ($state, $set, $get) {
                                $sourceWarehouseId = $get('../../warehouse_id');
                                $itemId = $state;
                                $company = TenancyHelper::getCurrentCompany();
                                $invItemStock = InvItemStock::query()->where('company_id', $company->id)->where('warehouse_id', $sourceWarehouseId)->where('item_id', $itemId)->first();
                                if ($invItemStock) {
                                    $set('qty_on_hand', $invItemStock->qty_on_hand);
                                    $set('qty_free_to_use', $invItemStock->qty_free_to_use);
                                } else {
                                    $set('qty_on_hand', 0);
                                    $set('qty_free_to_use', 0);
                                }
                            },
                            callbackSelect: function (Select $select, $get) {
                                $select->distinct();
                            }),
                        ...FilamentComponentHelper::generateSelectJsonForms(field: 'uom', label: 'UOM', model: TenancyHelper::addWhereCurrentCompany(InvUom::class), model_label: 'name'),
                        Forms\Components\TextInput::make('waybill_no')
                            ->label('Waybill No'),
                        Forms\Components\Textarea::make('description'),
                        Forms\Components\TextInput::make('qty_on_hand')
                            ->numeric()
                            ->default(0)
                            ->reactive()
                            ->label('SOH (Stock On Hand)')
                            ->readOnly()
                        ,
                        Forms\Components\TextInput::make('qty_free_to_use')
                            ->numeric()
                            ->default(0)
                            ->reactive()
                            ->label('Stock Available')
                            ->readOnly()
                        ,
                        Forms\Components\TextInput::make('qty')
                            ->numeric()
                            ->label('Qty')
                            ->default(0)
                            ->reactive()
                            ->callAfterStateUpdated(function ($state, $set, $get) {
                                $freeToUse = $get('qty_free_to_use');
                                $qty_qty_free_to_use_diff = $freeToUse - $state;
                                $set('qty_qty_free_to_use_diff', $qty_qty_free_to_use_diff);
                                if($qty_qty_free_to_use_diff < 0) {
                                    $set('../../sub_state','outstanding');
                                }else{
                                    $set('../../sub_state','ok');
                                }
                            })
                            ->required(),
                        Placeholder::make('display_qty_qty_free_to_use_diff')
                            ->label('Difference (Stock Available)')
                            ->content(function ($get) {
                                $qty = $get('qty_free_to_use') ?? 0;
                                $qty_counted = $get('qty') ?? 0;
//                                $diff = $qty_counted - $qty;
                                $diff = $qty - $qty_counted;

                                return $diff;
                            })
                            ->reactive(),
                        Hidden::make('qty_qty_free_to_use_diff'),
                        Placeholder::make('status_qty_qty_free_to_use_diff')
                            ->label('Status')
                            ->content(function ($get, $set) {
                                $qty = $get('qty_free_to_use') ?? 0;
                                $qty_counted = $get('qty') ?? 0;
                                //                                $diff = $qty_counted - $qty;
                                $diff = $qty - $qty_counted;

                                if ($diff < 0) {
                                    // Over
                                    return new HtmlString('<span class="text-red-600">🔺 Outstanding ('.$diff.')</span>');
                                } else {
                                    // Ok
                                    return new HtmlString('<span class="text-green-600">✅ Ok</span>');
                                }
                            })
                            ->reactive(),
                    ])
                    ->defaultItems(1)
                    ->columnSpanFull()
                    ->columns(4)
                    ->columnSpan('full')
                    ->createItemButtonLabel('Add Item'),


                Repeater::make('locations')
                    ->relationship('locations')
                    ->label('Binning List')
                    ->schema([
                        ...FilamentComponentHelper::generateSelectJsonForms(field: 'item', label: 'Item',
                            model: TenancyHelper::addWhereCurrentCompany(InvItem::class),
                            addWhere: function ($query, $get) {
                                $item_ids = collect($get('../../manifests'))->pluck('item_id');
                                Notification::make('notif')->title("{json_encode($item_ids)})")->danger()->send();
                                return $query->whereIn('id', $item_ids);
                            },
                            model_label: 'name', model_label_formula: '{{code}} / {{name}} / {{serial_number}} / {{item_alternative_row->>\'name\'}}', is_required: true, jsonType: 'full'),
                        ...FilamentComponentHelper::generateSelectJsonForms(field: 'location', label: 'Location', model: TenancyHelper::addWhereCurrentCompany(InvLocation::class), model_label: 'name', is_required: false),
                        TextInput::make('qty')
                            ->numeric(),
                    ])
                    ->addable(false)
                    ->deletable(false)
                    ->columnSpanFull()
                    ->columns(3)
                    ->hidden(function($get){
                        return $get('step') < 2;
                    })
                    ->columnSpan('full'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->label('Code')
                    ->searchable(),
                Tables\Columns\TextColumn::make('warehouse_row.name')
                    ->label('From Warehouse'),
                Tables\Columns\TextColumn::make('location_row.name')
                    ->label('From Location'),
                Tables\Columns\TextColumn::make('destination_warehouse_row.name')
                    ->label('To Warehouse'),
                Tables\Columns\TextColumn::make('destination_location_row.name')
                    ->label('To Location'),
                Tables\Columns\TextColumn::make('documentable_no')
                    ->label('Reference Document No'),
                Tables\Columns\TextColumn::make('state')
                    ->label('State'),
                Tables\Columns\TextColumn::make('sub_state')
                    ->label('Sub State'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->modifyQueryUsing(function (Builder $query) {
                return $query->where('sub_type', 'warehouse_transfer');
            })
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
            'index' => Pages\ListInvItemStockPickingWarehouseTransfers::route('/'),
            'create' => Pages\CreateInvItemStockPickingWarehouseTransfer::route('/create'),
            'edit' => Pages\EditInvItemStockPickingWarehouseTransfer::route('/{record}/edit'),
        ];
    }
}
