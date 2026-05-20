<?php

namespace Modules\Purchasing\Filament\Resources;

use App\Filament\Forms\Components\Fieldset;
use App\Filament\Forms\Components\Hidden;
use App\Filament\Forms\Components\Placeholder;
use App\Filament\Forms\Components\Radio;
use App\Filament\Forms\Components\Repeater;
use App\Filament\Forms\Components\Select;
use App\Helpers\FilamentComponentHelper;
use App\Helpers\TenancyHelper;
use App\Models\Resources\ResPartner;
use Modules\Inventory\Models\InvItem;
use Modules\Inventory\Models\InvItemStockPicking;
use Modules\Inventory\Models\InvLocation;
use Modules\Inventory\Models\InvWarehouse;
use Modules\Purchasing\Filament\Resources\PchPurchaseOrderResource\Pages;
use Modules\Purchasing\Filament\Resources\PchPurchaseOrderResource\RelationManagers;
use Modules\Purchasing\Models\PchPurchaseOrder;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Modules\Purchasing\Models\PchRequest;

class PchPurchaseOrderResource extends Resource
{
    protected static ?string $model = PchPurchaseOrder::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?int $navigationSort = 2;

    protected static ?string $label = 'Purchase Order';

    protected static ?string $navigationLabel = 'Purchase Order';

    protected static ?string $navigationGroup = 'Purchasing';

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
                    ...FilamentComponentHelper::generateSelectJsonForms(field: 'vendor', label: 'Vendor', model: TenancyHelper::addWhereCurrentCompany(ResPartner::query()->where('is_vendor', true)), model_label: 'name', model_label_formula: '{{code}} / {{name}}'),

                    Forms\Components\Hidden::make('type')->default('purchase_request'),
                    Fieldset::make('documentable')->label('Source Document')->schema([
                        Radio::make('documentable_source_type')
                            ->label('Type')
                            ->reactive()
                            ->required()
                            ->inline()
                            ->default('purchase_request')
                            ->options([
                                'purchase_request' => 'Purchase Request',
                                'outstanding' => 'Recommended Order Buy',
                                'other' => 'Other',
                            ]),

                        Forms\Components\Select::make('documentable_id')
                            ->label('Source Document')
                            ->searchable()
                            ->options(fn($get) => match ($get('documentable_source_type')) {
//                            'App\Models\PurchaseOrder' => \App\Models\PurchaseOrder::pluck('code', 'id'),
                                'purchase_request' => PchRequest::query()
                                    ->pluck('code', 'id'),
                                default => [],
                            })
                            ->hidden(function ($get) {
                                return $get('documentable_source_type') === 'other'
                                    || $get('documentable_source_type') === ''
                                    || $get('documentable_source_type') === null;
                            })
                            ->reactive()
                            ->afterStateUpdated(function ($state, $get, $set) {
                                $sub_type = $get('documentable_source_type');
                                if (!$state || !$sub_type || $sub_type === 'other') return;

                                //tambahan
                                $set('manifests', []);

                                if ($sub_type == 'purchase_request') {
                                $model = PchRequest::query()->find($state);
                                } else {
                                    $model = InvItemStockPicking::query()->find($state);
                                }
                                if (!$model) return;

                                if ($sub_type == 'purchase_request') {
                                $model = PchRequest::query()->find($state);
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
                                        'item_name' => $line->item_name ?? '',
                                        'spesification' => $line->spesification ?? '',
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
                    ]),
                    Forms\Components\Textarea::make('note')->columnSpanFull(),
                ])->columns(4)
                    ->columnSpanFull(),

                // DETAIL
                Repeater::make('manifests')
                    ->relationship('manifests')
                    ->schema([
                        Hidden::make('is_item_reserved')->default(true),
                        ...FilamentComponentHelper::generateSelectJsonForms(field: 'item', label: 'Item', model: TenancyHelper::addWhereCurrentCompany(InvItem::class), model_label: 'name', model_label_formula: '{{code}} / {{name}} / {{serial_number}} / {{item_alternative_row->>\'name\'}}', is_required: true, jsonType: 'full',
                            callbackSelect: function (Select $select, $get) {
                                $select->distinct();
                            }),
                        Forms\Components\TextInput::make('item_name'),
                        Select::make('vendor')->options([
                            'vendor1' => 'Vendor 1',
                            'vendor2' => 'Vendor 2',
                        ]),

                        Forms\Components\Textarea::make('spesification'),
                        Forms\Components\Textarea::make('description'),
                        Forms\Components\TextInput::make('qty')
                            ->numeric()
                            ->default(0)
                            ->reactive()
                            ->label('Qty')
//                            ->readOnly()
                        ,
                        Placeholder::make('is_available_vendor')->content('Is Available'),
                    ])
                    ->defaultItems(1)
                    ->columnSpanFull()
                    ->columns(4)
                    ->columnSpan('full')
                    ->createItemButtonLabel('Add Item'),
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
            'index' => Pages\ListPchPurchaseOrders::route('/'),
            'create' => Pages\CreatePchPurchaseOrder::route('/create'),
            'edit' => Pages\EditPchPurchaseOrder::route('/{record}/edit'),
        ];
    }
}
