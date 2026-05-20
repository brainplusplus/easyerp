<?php

namespace Modules\Inventory\Filament\Resources;

use App\Helpers\FilamentComponentHelper;
use App\Helpers\FileHelper;
use App\Helpers\TenancyHelper;
use App\Models\Resources\ResCountry;
use App\Models\Resources\ResPartner;
use App\Models\Resources\ResUser;
use Carbon\Carbon;
use Filament\Tables\Enums\FiltersLayout;
use Icetalker\FilamentTableRepeater\Forms\Components\TableRepeater;
use Modules\Inventory\Filament\Resources\InvItemResource\Pages;
use Modules\Inventory\Filament\Resources\InvItemResource\RelationManagers;
use Modules\Inventory\Models\InvItem;
use App\Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use App\Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Modules\Inventory\Models\InvItemAlternative;
use Modules\Inventory\Models\InvItemType;
use Modules\Inventory\Models\InvLocation;
use Modules\Inventory\Models\InvUom;

class InvItemResource extends Resource
{
    protected static ?string $model = InvItem::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?int $navigationSort = 8;
    protected static ?string $label = 'Item';

    protected static ?string $navigationLabel = 'Item';

    protected static ?string $navigationGroup = 'Configuration - Item';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                FilamentComponentHelper::generateFileUploadImage([
                    'id' => 'photo_url',
                    'label' => 'Photo',
                    'placeholder' => '',
                    'prefix' => 'photo',
                    'folder' => 'photo/inv/item',
                    'required' => false,
                    'min_size' => 0,
                    'max_size' => 1024 * 5, // 10Mb
                ]),
                Forms\Components\TextInput::make('code')
                    ->label('Code/RN')
                    ->maxLength(255),
                Forms\Components\TextInput::make('serial_number')
                    ->label('Part Number/Serial Number')
                    ->maxLength(255),
//                Forms\Components\TextInput::make('hs_code')
//                    ->maxLength(255),
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('description')
                    ->maxLength(255),
//                Forms\Components\Toggle::make('can_be_sold'),
//                Forms\Components\Toggle::make('can_be_purchased'),
//                Forms\Components\Toggle::make('can_be_expensed'),
                ...FilamentComponentHelper::generateSelectJsonForms(field: 'uom', label: 'UOM', model: TenancyHelper::addWhereCurrentCompany(InvUom::class), model_label: 'name'),
                ...FilamentComponentHelper::generateSelectJsonForms(field: 'purchase_uom', label: 'Purchase UOM', model: TenancyHelper::addWhereCurrentCompany(InvUom::class), model_label: 'name'),
                Forms\Components\TextInput::make('weight')
                    ->numeric()->default(0),
                Forms\Components\TextInput::make('volume')
                    ->numeric()->default(0),
                Forms\Components\TextInput::make('price')
                    ->numeric()->default(0),
                ...FilamentComponentHelper::generateSelectJsonForms(field: 'origin_country', label: 'Origin Country', model: ResCountry::class, model_label: 'name'),
                ...FilamentComponentHelper::generateSelectJsonForms(field: 'item_type', label: 'Item Type', model: TenancyHelper::addWhereCurrentCompany(InvItemType::class), model_label: 'name'),
                ...FilamentComponentHelper::generateSelectJsonForms(field: 'item_alternative', label: 'EGI Unit', model: TenancyHelper::addWhereCurrentCompany(InvItemAlternative::class), model_label: 'name'),
                ...FilamentComponentHelper::generateSelectJsonForms(field: 'production_location', label: 'Production Location', model: TenancyHelper::addWhereCurrentCompany(InvLocation::class), model_label: 'name'),
                ...FilamentComponentHelper::generateSelectJsonForms(field: 'inventory_location', label: 'Inventory Location', model: TenancyHelper::addWhereCurrentCompany(InvLocation::class), model_label: 'name'),
                Forms\Components\Fieldset::make('Vendors')->schema([
                    TableRepeater::make('vendors')
                        ->hiddenLabel(true)
                        ->schema([
                            ...FilamentComponentHelper::generateSelectJsonForms(field: 'vendor', label: 'Vendor', model: TenancyHelper::addWhereCurrentCompany(ResPartner::query()->where('is_vendor', true)), model_label: 'name', model_label_formula: '{{code}} / {{name}}'),
                            Forms\Components\TextInput::make('price')
                                ->numeric()->default(0),
                            Forms\Components\TextInput::make('delivery_lead_time')
                                ->numeric()->default(0),
                        ])
                        ->reorderable()
                        ->cloneable()
                        ->collapsible()
                        ->columnSpan('full'),
                ])->columns(1)->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->label('RN')
                    ->searchable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('serial_number')
                    ->searchable()
                    ->label('Part Number/Serial Number'),
                Tables\Columns\TextColumn::make('item_type_row.name')
                    ->searchable(condition: [">'name'"])
                    ->label('Item Type'),
                Tables\Columns\TextColumn::make('item_alternative_row.name')
                    ->searchable(condition: [">'name'"])
                    ->label('EGI Unit'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                // Filters
                Tables\Filters\Filter::make('filters')
                    ->label('Filter')
                    ->form([
                        Forms\Components\Fieldset::make('Filters')
                            ->hiddenLabel(true)
                            ->schema([
                                FilamentComponentHelper::generateSelectForms(field: 'vendor_id', label: 'Vendor', model: TenancyHelper::addWhereCurrentCompany(ResPartner::query()->where('is_vendor', true)), model_label: 'name'),
                                FilamentComponentHelper::generateSelectForms(field: 'item_type_id', label: 'Item Type', model: TenancyHelper::addWhereCurrentCompany(InvItemType::class), model_label: 'name'),
                                FilamentComponentHelper::generateSelectForms(field: 'item_alternative_id', label: 'EGI Unit', model: TenancyHelper::addWhereCurrentCompany(InvItemAlternative::class), model_label: 'name'),
                            ])->columns(4)
                            ->columnSpanFull()
                    ])
                    ->columnSpanFull()
                    ->query(function (Builder $query, array $data) {
                        $vendorId = $data['vendor_id'];
                        $itemTypeId = $data['item_type_id'];
                        $itemAlternativeId = $data['item_alternative_id'];
                        if (!empty($vendorId)) {
                            $vendorIds = [$vendorId];
                            $quotedVendorIds = implode(',', array_map(fn($id) => "'" . $id . "'", $vendorIds));
                            $query->whereRaw("
                                        EXISTS (
                                            SELECT 1 FROM jsonb_array_elements(vendors) AS vendor
                                            WHERE vendor->>'vendor_id' IN ($quotedVendorIds)
                                        )
                                    ");
                        }
                        if (!empty($itemTypeId)) {
                            $query->where('item_type_id', $itemTypeId);
                        }
                        if (!empty($itemAlternativeId)) {
                            $query->where('item_alternative_id', $itemAlternativeId);
                        }
                    })
            ])
//            ->deferFilters()
            ->filtersLayout(filtersLayout: FiltersLayout::AboveContent)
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
            'index' => Pages\ListInvItems::route('/'),
            'create' => Pages\CreateInvItem::route('/create'),
            'edit' => Pages\EditInvItem::route('/{record}/edit'),
        ];
    }
}
