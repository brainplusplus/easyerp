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
use App\Models\Resources\ResPartner;
use App\Models\Resources\ResUser;
use Filament\Notifications\Notification;
use Filament\Support\Enums\MaxWidth;
use Icetalker\FilamentTableRepeater\Forms\Components\TableRepeater;
use Illuminate\Support\HtmlString;
use Modules\HumanResource\Models\HrEmployee;
use Modules\Inventory\Filament\Resources\InvItemStockPickingReceivingResource\Pages;
use Modules\Inventory\Filament\Resources\InvItemStockPickingReceivingResource\RelationManagers;
use Modules\Inventory\Models\InvItem;
use Modules\Inventory\Models\InvItemStock;
use Modules\Inventory\Models\InvItemStockLocation;
use Modules\Inventory\Models\InvItemStockPicking;
use Modules\Inventory\Models\InvItemStockPickingReceiving;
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

class InvItemStockPickingReceivingResource extends Resource
{
    protected static ?string $model = InvItemStockPicking::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?int $navigationSort = 1;

    protected static ?string $label = 'Receiving';

    protected static ?string $navigationLabel = 'Receiving';

    protected static ?string $navigationGroup = 'Stock Pickings';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // HEADER
                Forms\Components\Group::make([
                    Forms\Components\TextInput::make('code'),
                    Placeholder::make('state')
                        ->label('State')
                        ->visible(fn($get) => !empty($get('id')))
                        ->content(fn ($get) => $get('state')),
                    Radio::make('type')
                        ->label('Type')
                        ->reactive()
                        ->required()
                        ->inline()
                        ->default('internal')
                        ->options([
                            'internal' => 'Internal',
                            'incoming' => 'External',
                            'return' => 'Return',
                        ]),

                    Forms\Components\Hidden::make('sub_type')->default('receive'),
                    Forms\Components\DateTimePicker::make('schedule_datetime'),
                    Fieldset::make('recipient')->label('Recipient')->schema([
                        Forms\Components\Select::make('pickingable_source_type')
                            ->label('Recipient Type')
                            ->options(function ($get) {
                                $type = $get('type');
                                if ($type == 'return') {
                                    return [
                                        'user' => 'User',
                                        'employee' => 'Employee',
                                        'vendor' => 'Vendor',
                                    ];
                                } elseif ($type == 'incoming') {
                                    return [
                                        'vendor' => 'Vendor',
                                    ];
                                } elseif ($type == 'internal') {
                                    return [
                                        'user' => 'User',
                                        'employee' => 'Employee',
                                    ];
                                }
                            })
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                if (empty($state)) {
                                    $set('pickingable_type', null);
                                    $set('pickingable_id', null);
                                } elseif ($state == 'user') {
                                    $set('pickingable_type', ResUser::class);
                                    $set('pickingable_id', null);
                                } elseif ($state == 'employee') {
                                    $set('pickingable_type', HrEmployee::class);
                                    $set('pickingable_id', null);
                                } elseif ($state == 'vendor') {
                                    $set('pickingable_type', ResPartner::class);
                                    $set('pickingable_id', null);

                                    $location = InvLocation::query()
                                        ->where('company_id', TenancyHelper::getCurrentCompany()->id)
                                        ->where('type', 'supplier')
                                        ->first();
                                    if ($location) {
                                        $set('destination_location_id', $location->id);
                                        $set('destination_location_row', $location->toArrayJson());
                                        $set('destination_warehouse_id', null);
                                        $set('destination_warehouse_row', null);
                                    }

                                } else {
//                                $set('pickingable_type', InvItemStockPicking::class);
//                                $set('pickingable_id', null);
                                }
                            }),
                        Forms\Components\Select::make('pickingable_id')
                            ->label('Recipient')
                            ->searchable()
                            ->options(function ($get) {
                                $company = TenancyHelper::getCurrentCompany();
                                return match ($get('pickingable_source_type')) {
                                    'user' => ResUser::query()
                                        ->where('company_id', $company->id)
                                        ->pluck('email', 'id'),
                                    'employee' => HrEmployee::query()
                                        ->where('company_id', $company->id)
                                        ->pluck('name', 'id'),
                                    'vendor' => ResPartner::query()
                                        ->where('company_id', $company->id)
                                        ->where('is_vendor', true)
                                        ->pluck('name', 'id'),
                                    default => [],
                                };
                            })
                            ->hidden(function ($get) {
                                return empty($get('pickingable_source_type'));
                            })
                            ->reactive(),
                    ]),
                    Fieldset::make('documentable')->label('Source Document')->schema([
                        Forms\Components\Select::make('documentable_source_sub_type')
                            ->label('Source Type')
                            ->options(function ($get) {
                                $type = $get('type');
                                if ($type == 'return') {
                                    return [
                                        'receive' => 'Receive',
                                    ];
                                } elseif ($type == 'outgoing') {
                                    return [
                                        'po' => 'Purchase Order',
                                    ];
                                } elseif ($type == 'internal') {
                                    return [
                                        'warehouse_request' => 'Warehouse Request',
                                        'warehouse_transfer' => 'Warehouse Transfer',
                                        'issuing' => 'Issuing',
                                    ];
                                }
                            })
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                if (empty($state)) {
                                    $set('documentable_type', null);
                                    $set('documentable_id', null);
                                } elseif ($state == 'po') {

                                } else {
                                    $set('documentable_type', InvItemStockPicking::class);
                                    $set('documentable_id', null);
                                }
                            }),

                        Forms\Components\Select::make('documentable_id')
                            ->label('Source Document')
                            ->searchable()
                            ->options(fn($get) => match ($get('documentable_source_sub_type')) {
//                            'App\Models\PurchaseOrder' => \App\Models\PurchaseOrder::pluck('code', 'id'),
                                'warehouse_request' => InvItemStockPicking::query()
                                    ->where('sub_type', 'warehouse_request')
                                    ->whereNotIn('state', ['draft', 'done'])
                                    ->pluck('code', 'id'),
                                'warehouse_transfer' => InvItemStockPicking::query()
                                    ->where('sub_type', 'warehouse_transfer')
                                    ->whereNotIn('state', ['draft', 'done'])
                                    ->pluck('code', 'id'),
                                'issuing' => InvItemStockPicking::query()
                                    ->where('sub_type', 'issuing')
                                    ->whereNotIn('state', ['draft', 'done'])
                                    ->pluck('code', 'id'),
                                default => [],
                            })
                            ->hidden(function ($get) {
                                return $get('documentable_source_sub_type') === 'other'
                                    || $get('documentable_source_sub_type') === ''
                                    || $get('documentable_source_sub_type') === null;
                            })
                            ->reactive()
                            ->afterStateUpdated(function ($state, $get, $set) {
                                $sub_type = $get('documentable_source_sub_type');
                                if (!$state || !$sub_type || $sub_type === 'other') return;

                                //tambahan
                                $set('manifests', []);

                                if ($sub_type == 'po') {
//                                $model = InvItemStockPicking::query()->find($state);
                                } else {
                                    $model = InvItemStockPicking::query()->find($state);
                                }
                                if (!$model) return;

                                if ($sub_type == 'po') {
//                                $model = InvItemStockPicking::query()->find($state);
                                } else {
                                    $set('documentable_source_type', $model->type);
                                }
                                $set('documentable_no', $model->code);
                                $manifests = collect($model->manifests ?? [])->map(function ($line) {
                                    return [
                                        'item_id' => $line->item_id,
                                        'item_row' => $line->item_row,
                                        'uom_id' => $line->uom_id,
                                        'uom_row' => $line->uom_row,
                                        'qty' => $line->qty,
                                        'qty_counted' => $line->qty,
                                        'description' => $line->description ?? '',
                                    ];
                                })->toArray();

                                $set('manifests', $manifests);
                            }),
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
                    ]),
                    Fieldset::make('Warehose & Location')->schema([
                        ...FilamentComponentHelper::generateSelectJsonForms(field: 'warehouse', label: 'Source Warehouse', model: TenancyHelper::addWhereCurrentCompany(InvWarehouse::class), model_label: 'name',
                            callbackSelect: function (Select $select, $get) {

                            },
                        ),
                        ...FilamentComponentHelper::generateSelectJsonForms(field: 'location', label: 'Source Location', model: TenancyHelper::addWhereCurrentCompany(InvLocation::class), model_label: 'name', is_required: false,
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
                            callbackSelect: function (Select $select, $get) {
                                $select->disabled(function ($get) {
                                    return $get('pickingable_source_type') == "vendor";
                                });
                            },
                        ),
                    ]),
                    Forms\Components\Textarea::make('note')->columnSpanFull(),
                ])->columns(4)
                    ->columnSpanFull(),

                // DETAIL
                Repeater::make('manifests')
                    ->relationship('manifests')
                    ->schema([
                        ...FilamentComponentHelper::generateSelectJsonForms(field: 'item', label: 'Item', model: TenancyHelper::addWhereCurrentCompany(InvItem::class), model_label: 'name', model_label_formula: '{{code}} / {{name}} / {{serial_number}} / {{item_alternative_row->>\'name\'}}', is_required: true, jsonType: 'full',
                            callbackSelect: function (Select $select, $get) {
                                $select->distinct();
                            }),
                        ...FilamentComponentHelper::generateSelectJsonForms(field: 'uom', label: 'UOM', model: TenancyHelper::addWhereCurrentCompany(InvUom::class), model_label: 'name'),
                        Forms\Components\TextInput::make('waybill_no')
                            ->label('Waybill No'),
                        Forms\Components\Textarea::make('description'),
                        Forms\Components\TextInput::make('qty')
                            ->numeric()
                            ->default(0)
                            ->reactive()
                            ->label('Planned Qty')
//                            ->readOnly()
                        ,
                        Forms\Components\TextInput::make('qty_counted')
                            ->numeric()
                            ->label('Received Qty')
                            ->default(0)
                            ->reactive()
                            ->required(),
                        Placeholder::make('difference_display')
                            ->label('Difference')
                            ->content(function ($get) {
                                $qty = $get('qty') ?? 0;
                                $qty_counted = $get('qty_counted') ?? 0;
                                $diff = $qty_counted - $qty;

                                return $diff;
                            })
                            ->reactive(),

                        Placeholder::make('status')
                            ->label('Status')
                            ->content(function ($get) {
                                $qty = $get('qty') ?? 0;
                                $qty_counted = $get('qty_counted') ?? 0;
                                $diff = $qty_counted - $qty;

                                if ($diff > 0) {
                                    // Over
                                    return new HtmlString('<span class="text-red-600">🔺 Over</span>');
                                } elseif ($diff < 0) {
                                    // Sort
                                    return new HtmlString('<span class="text-red-600">🔻 Sort</span>');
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


                Forms\Components\Actions::make([
                    Forms\Components\Actions\Action::make('addLocationWizards')
                        ->label('Manage Item Location From Manifests Wizard')
                        ->modalHeading('Manage Item Location From Manifests')
                        ->modalSubmitActionLabel('Save')
                        ->modalWidth('7xl')
                        ->form(function ($get) {
                            $getRoot   = $get;
                            $manifests = $get('manifests');
                            $locations = $get('locations');

                            // Satukan manifests dengan location_manifests
                            foreach ($manifests as $idx => $manifest) {
                                $manifests[$idx]['location_manifests'] = [];
                                foreach ($locations as $location) {
                                    if ($location['item_id'] == $manifest['item_id']) {
                                        $manifests[$idx]['location_manifests'][] = $location;
                                    }
                                }
                            }

                            // generate wizard steps
                            $steps = collect($manifests)
                                ->values() // reset key biar 0,1,2,...
                                ->map(function ($manifest, $index) use ($getRoot) {
                                    return Forms\Components\Wizard\Step::make("Manifest " . ($index + 1))
                                    ->schema([
                                        Fieldset::make('item')->schema([
                                            TextInput::make("manifests.$index.code")
                                                ->label('Item Code')
                                                ->default($manifest['code'] ?? '')
                                                ->disabled(),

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
                                                    is_required: true
                                                ),

                                                Placeholder::make('qty_available')
                                                    ->label('Qty Available')
                                                    ->content(function ($get) {
                                                        $location_id = $get('location_id');
                                                        $item_id     = $get('../../item_id');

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
                                                    ->content(function ($get) {
                                                        $location_id = $get('location_id');
                                                        $item_id     = $get('../../item_id');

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
                                                function (callable $get) use ($getRoot, $manifest) {
                                                    return function (string $attribute, $value, $fail) use ($get, $getRoot, $manifest) {
                                                        $expectedQty = (int)($manifest['qty_counted'] ?? 0);
                                                        $actualQty   = collect($value)->sum('qty');

                                                        if ($actualQty !== $expectedQty) {
                                                            $fail("Total Qty ($actualQty) harus sama dengan Qty di manifest ($expectedQty).");
                                                        }
                                                    };
                                                }
                                            ]),
                                    ]);
                            })->toArray();

                            return [
                                Forms\Components\Wizard::make($steps)->skippable(),
                            ];
                        })
                        ->action(function (array $data, callable $get, callable $set) {
                            $locations = [];

                            foreach ($data['manifests'] as $manifest) {
                                foreach ($manifest['location_manifests'] as $locDetail) {
                                    $locations[] = [
                                        'item_id'     => $manifest['item_id'],
                                        'location_id' => $locDetail['location_id'],
                                        'qty'         => $locDetail['qty'],
                                    ];
                                }
                            }

                            $set('locations', $locations);
                        }),
                ]),


                //https://laraveldaily.com/post/filament-add-custom-action-button-inside-form
                Forms\Components\Actions::make([
                    Forms\Components\Actions\Action::make('addLocations')
                        ->label('Manage Item Location From Manifests')
                        ->modalHeading('Manage Item Location From Manifests')
                        ->modalSubmitActionLabel('Save')
                        ->modalWidth('7xl')
                        ->form(function ($get) {
                            $getRoot = $get;
                            $manifests = $get('manifests');
                            $locations = $get('locations');

                            foreach($manifests as $idx => $manifest){
                                $manifests[$idx]['location_manifests'] = [];
                                foreach($locations as $location){
                                    if($location['item_id'] == $manifest['item_id']){
                                        $manifests[$idx]['location_manifests'][] = $location;
                                    }
                                }
                            }

                            return [
                                Repeater::make('locations')->label('Item Locations Of Manifests')->schema([

                                    Fieldset::make('item')->schema([
                                        ...FilamentComponentHelper::generateSelectJsonForms(field: 'item', label: 'Item',
                                            model: TenancyHelper::addWhereCurrentCompany(InvItem::class),
                                            addWhere: function ($query, $get) use ($manifests) {
                                                $item_ids = collect($manifests)->where('item_id', '!=', $get('code'))->pluck('item_id');
                                                Notification::make('notif')->title("{json_encode($item_ids)})")->danger()->send();
                                                return $query->whereIn('id', $item_ids);
                                            },
                                            callbackSelect: function (Select $select, $get) {
                                                $select->disabled(true)->dehydrated()->required();
                                            },
                                            model_label: 'name', model_label_formula: '{{code}} / {{name}} / {{serial_number}} / {{item_alternative_row->>\'name\'}}', is_required: true, jsonType: 'full'),


                                        TextInput::make('qty')
                                            ->label('Qty')
                                            ->readOnly()
                                            ->reactive(),
                                        TextInput::make('qty_counted')
                                            ->label('Qty Counted')
                                            ->readOnly()
                                            ->reactive(),
//                                           ->default(function ($get) use ($manifests) {
//                                               $item_id = $get('item_id');
////                                               Notification::make('notif')->title("id : {$item_id}")->danger()->send();
//                                               return collect($manifests)
//                                                   ->where('item_id', $get('item_id'))
//                                                   ->first()['qty_counted'] ?? '0';
//                                           }),
                                    ])->columns(3)->columnSpan('full'),
                                    Repeater::make('location_manifests')
                                        ->label('Detail Lokasi')
                                        ->schema([
                                            Hidden::make('item_id')->default($getRoot('item_id')),
                                            ...FilamentComponentHelper::generateSelectJsonForms(field: 'location', label: 'Location', model: TenancyHelper::addWhereCurrentCompany(InvLocation::query()->where('type','internal')), model_label: 'name', is_required: true,
//                                                addWhere: function ($query, $get) {
//                                                    $item_id = $get('../../item_id');
//                                                    $location_ids =InvItemStockLocation::query()
//                                                        ->where('company_id',TenancyHelper::getCurrentCompany()->id)
//                                                        ->where('item_id', $item_id)->pluck('location_id');
//                                                    return $query->whereIn('id', $location_ids);
//                                                }
                                            ),
                                            Placeholder::make('qty_available')->label('Qty Available')->content(function ($get) {
                                                $location_id = $get('location_id');
                                                $item_id = $get('../../item_id');
                                                $item_stock = InvItemStockLocation::query()
                                                    ->where('company_id',TenancyHelper::getCurrentCompany()->id)
                                                    ->where('item_id', $item_id)->where('location_id', $location_id)->first();
                                                return $item_stock['qty_free_to_use'] ?? 0;
                                            }),
                                            TextInput::make('qty')
                                                ->label('Qty')
                                                ->reactive()
                                                ->numeric()
                                                ->afterStateUpdated(function ($set, $state, $get) {
                                                    // Hitung total qty di semua location_manifests
                                                    $manifests = $get('../../location_manifests'); // relative ke root
                                                    $total = collect($manifests)->sum('qty');

                                                    $set('../../qty_counted', $total); // Set ke locations.qty
                                                })
                                                ->required(),
                                            Placeholder::make('qty_remains')->label('Qty Remains')->content(function ($get) {
                                                $location_id = $get('location_id');
                                                $item_id = $get('../../item_id');
                                                $item_stock = InvItemStockLocation::query()
                                                    ->where('company_id',TenancyHelper::getCurrentCompany()->id)
                                                    ->where('item_id', $item_id)->where('location_id', $location_id)->first();
                                                $qty_free_to_use = $item_stock['qty_free_to_use'] ?? 0;

                                                return $qty_free_to_use - $get('qty');
                                            }),
                                        ])
                                        ->columns(4)
                                        ->required()
                                        ->rules([
                                            function (callable $get) use ($getRoot) {
                                                return function (string $attribute, $value, $fail) use ($get, $getRoot) {
                                                    $expectedQty = (int)(collect($getRoot('manifests'))
                                                        ->where('item_id', $get('item_id'))
                                                        ->first()['qty_counted'] ?? 0);

                                                    $actualQty = collect($value)->sum('qty');
                                                    if ($actualQty !== $expectedQty) {
//                                                        Notification::make('notif')->title("Total qty ($actualQty) harus sama dengan qty counted ($expectedQty).")->danger()->send();
                                                        $fail("Total Qty ($actualQty) harus sama dengan Qty di manifest ($expectedQty).");
                                                    }
                                                };
                                            }
                                        ]),
                                ])->addable(false)->deletable(false)->default($manifests),

                            ];
                        })
                        ->action(function (array $data, callable $get, callable $set) {
                            $locations = [];

                            foreach($data['locations'] as $manifest) {
                                foreach ($manifest['location_manifests'] as $locDetail) {
                                    $locations[] = [
                                        'item_id' => $manifest['item_id'],
                                        'location_id' => $locDetail['location_id'],
                                        'qty' => $locDetail['qty'],
                                    ];
                                }
                            }

                            $set('locations', $locations);
                        })
                ]),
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
                Tables\Columns\TextColumn::make('destination_warehouse_row.name')
                    ->label('To Warehouse'),
                Tables\Columns\TextColumn::make('destination_location.name')
                    ->label('To Location'),
                Tables\Columns\TextColumn::make('documentable_no')
                    ->label('Reference Document No'),
                Tables\Columns\TextColumn::make('state')
                    ->label('State'),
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
                return $query->where('sub_type', 'receive');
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
            'index' => Pages\ListInvItemStockPickingReceivings::route('/'),
            'create' => Pages\CreateInvItemStockPickingReceiving::route('/create'),
            'edit' => Pages\EditInvItemStockPickingReceiving::route('/{record}/edit'),
        ];
    }
}
