<?php

namespace Modules\Purchasing\Filament\Resources;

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
use Illuminate\Support\HtmlString;
use Modules\HumanResource\Models\HrEmployee;
use Modules\Inventory\Models\InvItem;
use Modules\Inventory\Models\InvItemStock;
use Modules\Inventory\Models\InvItemStockPicking;
use Modules\Inventory\Models\InvLocation;
use Modules\Inventory\Models\InvUom;
use Modules\Inventory\Models\InvWarehouse;
use Modules\Purchasing\Filament\Resources\PchRequestResource\Pages;
use Modules\Purchasing\Filament\Resources\PchRequestResource\RelationManagers;
use Modules\Purchasing\Models\PchRequest;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PchRequestResource extends Resource
{
    protected static ?string $model = PchRequest::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?int $navigationSort = 1;

    protected static ?string $label = 'Purchasing Request';

    protected static ?string $navigationLabel = 'Purchasing Request';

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

                    Forms\Components\Hidden::make('type')->default('purchase_request'),
                    Fieldset::make('documentable')->label('Source Document')->schema([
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
                        Forms\Components\TextInput::make('item_name'),

                        Forms\Components\Textarea::make('spesification'),
                        Forms\Components\Textarea::make('description'),
                        Forms\Components\TextInput::make('qty')
                            ->numeric()
                            ->default(0)
                            ->reactive()
                            ->label('Qty')
//                            ->readOnly()
                        ,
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
            'index' => Pages\ListPchRequests::route('/'),
            'create' => Pages\CreatePchRequest::route('/create'),
            'edit' => Pages\EditPchRequest::route('/{record}/edit'),
        ];
    }
}
