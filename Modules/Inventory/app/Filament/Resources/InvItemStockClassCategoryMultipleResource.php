<?php

namespace Modules\Inventory\Filament\Resources;

use App\Filament\Tables\Actions\Action;
use App\Helpers\FilamentComponentHelper;
use App\Helpers\TenancyHelper;
use App\Models\Resources\ResBranch;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Tables\Enums\FiltersLayout;
use Modules\Inventory\Filament\Resources\InvItemStockClassCategoryMultipleResource\Pages;
use Modules\Inventory\Filament\Resources\InvItemStockClassCategoryMultipleResource\RelationManagers;
use Modules\Inventory\Models\InvItem;
use Modules\Inventory\Models\InvItemAlternative;
use Modules\Inventory\Models\InvItemStockClassCategory;
use App\Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Modules\Inventory\Models\InvItemType;
use Modules\Inventory\Models\InvStockCategory;
use Modules\Inventory\Models\InvStockClass;

class InvItemStockClassCategoryMultipleResource extends Resource
{
    protected static ?string $model = InvItem::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?int $navigationSort = 2;
    protected static ?string $label = 'Setting Stock Class Category Multiple';

    protected static ?string $navigationLabel = 'Setting Multiple';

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

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereHas('stockClassCategories'); // hanya ambil item yang punya relasi
    }
    public static function canCreate(): bool
    {
        return false;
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
                    ->searchable( condition: [">'name'"])
                    ->label('Item Type'),
                Tables\Columns\TextColumn::make('item_alternative_row.name')
                    ->searchable( condition: [">'name'"])
                    ->label('EGI Unit'),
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
                            ])->columns(4)
                            ->columnSpanFull()
                    ])
                    ->columnSpanFull()
                    ->query(function (Builder $query, array $data) {
                        $itemTypeId = $data['item_type_id'];
                        $itemAlternativeId = $data['item_alternative_id'];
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
            ->headerActions([
                Action::make('Add Stock Class Categories')
                    ->label('Add Stock Classes')
                    ->icon('heroicon-m-plus')
                    ->modalHeading('Add Stock Class Categories')
                    ->form([
                        ...FilamentComponentHelper::generateSelectJsonForms(
                                field: 'item',
                                label: 'Item',
                                model: TenancyHelper::addWhereCurrentCompany(InvItem::query()->whereDoesntHave('stockClassCategories')),
                                model_label: 'name',
                                model_label_formula: '{{code}} / {{name}} / {{serial_number}} / {{item_alternative_row->>\'name\'}}',
                                is_required: true,
                                jsonType: 'full'),
                        Forms\Components\Repeater::make('categories')
                            ->label('Branch & Stock Mapping')
                            ->schema([
                                ...self::getFormSelectBranch(null),
                                ...FilamentComponentHelper::generateSelectJsonForms(
                                    field: 'stock_class',
                                    label: 'Stock Class',
                                    model: TenancyHelper::addWhereCurrentCompany(InvStockClass::class),
                                    model_label: 'name',
                                    is_required: true
                                ),
                                ...FilamentComponentHelper::generateSelectJsonForms(
                                    field: 'stock_category',
                                    label: 'Stock Category',
                                    model: TenancyHelper::addWhereCurrentCompany(InvStockCategory::class),
                                    model_label: 'name',
                                    is_required: true
                                ),
                            ])
                            ->minItems(1)
                            ->columns(3)
                            ->rule(fn() => function (string $attribute, $value, \Closure $fail) {
                                $optionValues = collect($value)->pluck('branch_id');
                                $duplicates = $optionValues->duplicates();

                                if ($duplicates->isNotEmpty()) {
                                    Notification::make()
                                        ->title('The Branch must be unique.')
                                        ->danger()
                                        ->send();
                                }
                            })
                    ])
                    ->action(function (array $data) {
                        $itemId = $data['item_id'];
                        $item = InvItem::find($itemId);
                        $company = TenancyHelper::getCurrentCompany();
                        foreach ($data['categories'] as $row) {
                            $branch = ResBranch::find($row['branch_id']);
                            $stockClass = InvStockClass::find($row['stock_class_id']);
                            $stockCategory = InvStockCategory::find($row['stock_category_id']);
                            InvItemStockClassCategory::updateOrCreate(
                                [
                                    'item_id' => $item->id,
                                    'branch_id' => $branch->id,
                                    'company_id' => $company->id,
                                ],
                                [
                                    'item_row' => $item->toArray(),
                                    'branch_row' => $branch->toArrayJson(),
                                    'company_row' => $company->toArrayJson(),
                                    'stock_class_id' => $row['stock_class_id'],
                                    'stock_class_row' => $stockClass->toArrayJson(),
                                    'stock_category_id' => $row['stock_category_id'],
                                    'stock_category_row' => $stockCategory->toArrayJson(),
                                ]
                            );
                        }

                        Notification::make()
                            ->title('Stock Class Categories saved')
                            ->success()
                            ->send();
                    })
            ])
            ->actions([
                Action::make('Edit Stock Classes')
                    ->modalHeading('Manage Stock Class Categories')
                    ->form(fn(InvItem $record) => [
                        Forms\Components\Hidden::make('item_id')->default($record->id),
                        Forms\Components\TextInput::make('item')->label('Item')->disabled()->default("{$record->code} / {$record->name} / {$record->serial_number} / {$record->item_alternative_row['name']}"),
//                        ...self::getFormSelectItem($record),
                        Forms\Components\Repeater::make('categories')
                            ->label('Branch & Stock Mapping')
                            ->schema([
                                ...self::getFormSelectBranch(),
                                ...FilamentComponentHelper::generateSelectJsonForms(field: 'stock_class', label: 'Stock Class', model: TenancyHelper::addWhereCurrentCompany(InvStockClass::class), model_label: 'name', is_required: true),
                                ...FilamentComponentHelper::generateSelectJsonForms(field: 'stock_category', label: 'Stock Category', model: TenancyHelper::addWhereCurrentCompany(InvStockCategory::class), model_label: 'name', is_required: true),
                            ])
                            ->minItems(1)
                            ->columns(3)
                            ->default(
                                fn() => $record->stockClassCategories->map(fn($row) => [
                                    'branch_id' => $row->branch_id,
                                    'stock_class_id' => $row->stock_class_id,
                                    'stock_category_id' => $row->stock_category_id,
                                ])->toArray()
                            )->rule(fn() => function (string $attribute, $value, \Closure $fail) {
                                $optionValues = collect($value)->pluck('branch_id');
                                $duplicates = $optionValues->duplicates();

                                if ($duplicates->isNotEmpty()) {
                                    Notification::make()
                                        ->title('The Branch must be unique.')
                                        ->danger()
                                        ->send();
                                }
                            })
                    ])
                    ->action(function (array $data) {
                        $itemId = $data['item_id'];
                        $item = InvItem::find($itemId);
                        $company = TenancyHelper::getCurrentCompany();
                        foreach ($data['categories'] as $row) {
                            $branch = ResBranch::find($row['branch_id']);
                            $stockClass = InvStockClass::find($row['stock_class_id']);
                            $stockCategory = InvStockCategory::find($row['stock_category_id']);
                            InvItemStockClassCategory::updateOrCreate(
                                [
                                    'item_id' => $item->id,
                                    'branch_id' => $branch->id,
                                    'company_id' => $company->id,
                                ],
                                [
//                                    'item_row' => json_encode($item->toArray()),
                                    'item_row' => $item->toArray(),
                                    //                                    'branch_row' => json_encode($branch->toArrayJson()),
                                    'branch_row' => $branch->toArrayJson(),
                                    //                                    'company_row' => json_encode($company->toArrayJson()),
                                    'company_row' => $company->toArrayJson(),
                                    'stock_class_id' => $row['stock_class_id'],
//                                    'stock_class_row' => json_encode($stockClass->toArrayJson()),
                                    'stock_class_row' => $stockClass->toArrayJson(),
                                    'stock_category_id' => $row['stock_category_id'],
//                                    'stock_category_row' => json_encode($stockCategory->toArrayJson()),
                                    'stock_category_row' => $stockCategory->toArrayJson(),
                                ]
                            );
                        }

                        Notification::make()
                            ->title('Setting Stock Class Categories updated')
                            ->success()
                            ->send();
                    })
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getFormSelectItem($record)
    {
        $forms = FilamentComponentHelper::generateSelectJsonForms(field: 'item', label: 'Item', model: TenancyHelper::addWhereCurrentCompany(InvItem::class), model_label: 'name', model_label_formula: '{{code}} / {{name}} / {{serial_number}} / {{item_alternative_row->>\'name\'}}', is_required: true, jsonType: 'full');
        $forms[0] = $forms[0]->dehyrdrated(false);
        if($record) {
            $forms[0] = $forms[0]->default($record->id);
        }
        return $forms;
    }

    public static function getFormSelectBranch()
    {
        $forms = FilamentComponentHelper::generateSelectJsonForms(field: 'branch', label: 'Site', model: TenancyHelper::addWhereCurrentCompany(ResBranch::class), model_label: 'name', is_required: true);
//       $forms[0] = $forms[0]->rule(function ($get) {
//           return \Illuminate\Validation\Rule::unique('inv_item_stock_class_categories')
//               ->where(function ($query) use ($get) {
//                   return $query->where('item_id', $get('../../item_id'));
//               });
//       });
        return $forms;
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
            'index' => Pages\ListInvItemStockClassCategoryMultiples::route('/'),
            'create' => Pages\CreateInvItemStockClassCategoryMultiple::route('/create'),
            'edit' => Pages\EditInvItemStockClassCategoryMultiple::route('/{record}/edit'),
        ];
    }
}
