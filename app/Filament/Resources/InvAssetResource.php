<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InvAssetResource\Pages;
use App\Filament\Resources\InvAssetResource\RelationManagers;
use App\Models\InvAsset;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class InvAssetResource extends Resource
{
    protected static ?string $model = InvAsset::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Master Data Inventory';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('item_category_id')->required(),
Forms\Components\TextInput::make('item_category')->required(),
Forms\Components\TextInput::make('company_id')->required(),
Forms\Components\TextInput::make('can_be_sold')->required(),
Forms\Components\TextInput::make('can_be_purchased')->required(),
Forms\Components\TextInput::make('can_be_expensed')->required(),
Forms\Components\TextInput::make('uom_id')->required(),
Forms\Components\TextInput::make('created_by')->required(),
Forms\Components\TextInput::make('uom')->required(),
Forms\Components\TextInput::make('updated_by')->required(),
Forms\Components\TextInput::make('purchase_uom_id')->required(),
Forms\Components\TextInput::make('deleted_by')->required(),
Forms\Components\TextInput::make('purchase_uom')->required(),
Forms\Components\TextInput::make('company')->required(),
Forms\Components\TextInput::make('deleted_name')->required(),
Forms\Components\TextInput::make('code')->required(),
Forms\Components\TextInput::make('old_code')->required(),
Forms\Components\TextInput::make('name')->required(),
Forms\Components\TextInput::make('img_photo')->required(),
Forms\Components\TextInput::make('type')->required(),
Forms\Components\TextInput::make('rn_type')->required(),
Forms\Components\TextInput::make('rn_number')->required(),
Forms\Components\TextInput::make('en_number')->required(),
Forms\Components\TextInput::make('unit_egi')->required(),
Forms\Components\TextInput::make('part_number')->required(),
Forms\Components\TextInput::make('criteria_parts')->required(),
Forms\Components\TextInput::make('description')->required(),
Forms\Components\TextInput::make('notes')->required(),
Forms\Components\TextInput::make('created_name')->required(),
Forms\Components\TextInput::make('updated_name')->required()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('item_category_id')->sortable()->searchable(),
Tables\Columns\TextColumn::make('item_category')->sortable()->searchable(),
Tables\Columns\TextColumn::make('company_id')->sortable()->searchable(),
Tables\Columns\TextColumn::make('can_be_sold')->sortable()->searchable(),
Tables\Columns\TextColumn::make('can_be_purchased')->sortable()->searchable(),
Tables\Columns\TextColumn::make('can_be_expensed')->sortable()->searchable(),
Tables\Columns\TextColumn::make('uom_id')->sortable()->searchable(),
Tables\Columns\TextColumn::make('created_by')->sortable()->searchable(),
Tables\Columns\TextColumn::make('uom')->sortable()->searchable(),
Tables\Columns\TextColumn::make('updated_by')->sortable()->searchable(),
Tables\Columns\TextColumn::make('purchase_uom_id')->sortable()->searchable(),
Tables\Columns\TextColumn::make('deleted_by')->sortable()->searchable(),
Tables\Columns\TextColumn::make('purchase_uom')->sortable()->searchable(),
Tables\Columns\TextColumn::make('company')->sortable()->searchable(),
Tables\Columns\TextColumn::make('deleted_name')->sortable()->searchable(),
Tables\Columns\TextColumn::make('code')->sortable()->searchable(),
Tables\Columns\TextColumn::make('old_code')->sortable()->searchable(),
Tables\Columns\TextColumn::make('name')->sortable()->searchable(),
Tables\Columns\TextColumn::make('img_photo')->sortable()->searchable(),
Tables\Columns\TextColumn::make('type')->sortable()->searchable(),
Tables\Columns\TextColumn::make('rn_type')->sortable()->searchable(),
Tables\Columns\TextColumn::make('rn_number')->sortable()->searchable(),
Tables\Columns\TextColumn::make('en_number')->sortable()->searchable(),
Tables\Columns\TextColumn::make('unit_egi')->sortable()->searchable(),
Tables\Columns\TextColumn::make('part_number')->sortable()->searchable(),
Tables\Columns\TextColumn::make('criteria_parts')->sortable()->searchable(),
Tables\Columns\TextColumn::make('description')->sortable()->searchable(),
Tables\Columns\TextColumn::make('notes')->sortable()->searchable(),
Tables\Columns\TextColumn::make('created_name')->sortable()->searchable(),
Tables\Columns\TextColumn::make('updated_name')->sortable()->searchable()
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListInvAssets::route('/'),
            'create' => Pages\CreateInvAsset::route('/create'),
            'view' => Pages\ViewInvAsset::route('/{record}'),
            'edit' => Pages\EditInvAsset::route('/{record}/edit'),
        ];
    }
}
