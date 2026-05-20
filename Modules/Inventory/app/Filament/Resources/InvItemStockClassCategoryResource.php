<?php

namespace Modules\Inventory\Filament\Resources;

use App\Helpers\FilamentComponentHelper;
use App\Helpers\TenancyHelper;
use App\Models\Resources\ResBranch;
use Filament\Tables\Enums\FiltersLayout;
use Modules\Inventory\Filament\Resources\InvItemStockClassCategoryResource\Pages;
use Modules\Inventory\Filament\Resources\InvItemStockClassCategoryResource\RelationManagers;
use Modules\Inventory\Models\InvItem;
use Modules\Inventory\Models\InvItemAlternative;
use Modules\Inventory\Models\InvItemStockClassCategory;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Modules\Inventory\Models\InvItemType;
use Modules\Inventory\Models\InvStockCategory;
use Modules\Inventory\Models\InvStockClass;

class InvItemStockClassCategoryResource extends Resource
{
    protected static ?string $model = InvItemStockClassCategory::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?int $navigationSort = 1;
    protected static ?string $label = 'Setting Stock Class Category';

    protected static ?string $navigationLabel = 'Setting';

    protected static ?string $navigationGroup = 'Stock Class Category';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                ...FilamentComponentHelper::generateSelectJsonForms(field: 'item', label: 'Item', model: TenancyHelper::addWhereCurrentCompany(InvItem::class), model_label: 'name', model_label_formula: '{{code}} / {{name}} / {{serial_number}} / {{item_alternative_row->>\'name\'}}', is_required: true, jsonType: 'full'),
                ...FilamentComponentHelper::generateSelectJsonForms(field: 'branch', label: 'Site', model: TenancyHelper::addWhereCurrentCompany(ResBranch::class), model_label: 'name', is_required: true),
                ...FilamentComponentHelper::generateSelectJsonForms(field: 'stock_class', label: 'Stock Class', model: TenancyHelper::addWhereCurrentCompany(InvStockClass::class), model_label: 'name', is_required: true),
                ...FilamentComponentHelper::generateSelectJsonForms(field: 'stock_category', label: 'Stock Category', model: TenancyHelper::addWhereCurrentCompany(InvStockCategory::class), model_label: 'name', is_required: true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('item_row.code')
                    ->searchable( condition: [">'code'"])
                    ->label('Item RN'),
                Tables\Columns\TextColumn::make('item_row.name')
                    ->searchable( condition: [">'name'"])
                    ->label('Item Name'),
                Tables\Columns\TextColumn::make('item_row.serial_number')
                    ->searchable( condition: [">'serial_number'"])
                    ->label('Item Part Number/Serial Number'),
                Tables\Columns\TextColumn::make('item_row.item_type_row.name')
                    ->searchable(
                        query: function (\Illuminate\Database\Eloquent\Builder $query, string $search) {
                            $query->whereRaw(
                                "item_row->'item_type_row'->>'name' ILIKE ?",
                                ["%{$search}%"]
                            );
                        }
                    )
                    ->label('Item Type'),
                Tables\Columns\TextColumn::make('item_row.item_alternative_row.name')
                    ->searchable(
                        query: function (\Illuminate\Database\Eloquent\Builder $query, string $search) {
                            $query->whereRaw(
                                "item_row->'item_alternative_row'->>'name' ILIKE ?",
                                ["%{$search}%"]
                            );
                        }
                    )
                    ->label('EGI Unit'),
                Tables\Columns\TextColumn::make('branch_row.name')
                    ->searchable( condition: [">'name'"])
                    ->label('Site'),
                Tables\Columns\TextColumn::make('stock_class_row.name')
                    ->searchable( condition: [">'name'"])
                    ->label('Stock Class'),
                Tables\Columns\TextColumn::make('stock_category_row.name')
                    ->searchable( condition: [">'name'"])
                    ->label('Stock Category'),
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
                // Filters
                Tables\Filters\Filter::make('filters')
                    ->label('Filter')
                    ->form([
                        Forms\Components\Fieldset::make('Filters')
                            ->hiddenLabel(true)
                            ->schema([
                                FilamentComponentHelper::generateSelectForms(field: 'item_type_id', label: 'Item Type', model: TenancyHelper::addWhereCurrentCompany(InvItemType::class), model_label: 'name'),
                                FilamentComponentHelper::generateSelectForms(field: 'item_alternative_id', label: 'EGI Unit', model: TenancyHelper::addWhereCurrentCompany(InvItemAlternative::class), model_label: 'name'),
                                FilamentComponentHelper::generateSelectForms(field: 'branch_id', label: 'Site', model: TenancyHelper::addWhereCurrentCompany(ResBranch::class), model_label: 'name'),
                                FilamentComponentHelper::generateSelectForms(field: 'stock_class_id', label: 'Stock Class', model: TenancyHelper::addWhereCurrentCompany(InvStockClass::class), model_label: 'name'),
                                FilamentComponentHelper::generateSelectForms(field: 'stock_category_id', label: 'Stock Category', model: TenancyHelper::addWhereCurrentCompany(InvStockCategory::class), model_label: 'name'),
                            ])->columns(5)
                            ->columnSpanFull()
                    ])
                    ->columnSpanFull()
                    ->query(function (Builder $query, array $data) {
                        $itemTypeId = $data['item_type_id'];
                        $itemAlternativeId = $data['item_alternative_id'];
                        $branchId = $data['branch_id'];
                        $stockClassId = $data['stock_class_id'];
                        $stockCategoryId = $data['stock_category_id'];
                        if (!empty($itemTypeId)) {
                            $query->where('item_type_id', $itemTypeId);
                        }
                        if (!empty($itemAlternativeId)) {
                            $query->where('item_alternative_id', $itemAlternativeId);
                        }
                        if (!empty($branchId)) {
                            $query->where('branch_id', $branchId);
                        }
                        if (!empty($stockClassId)) {
                            $query->where('stock_class_id', $stockClassId);
                        }
                        if (!empty($stockCategoryId)) {
                            $query->where('stock_category_id', $stockCategoryId);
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
            'index' => Pages\ListInvItemStockClassCategories::route('/'),
            'create' => Pages\CreateInvItemStockClassCategory::route('/create'),
            'edit' => Pages\EditInvItemStockClassCategory::route('/{record}/edit'),
        ];
    }
}
