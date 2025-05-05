<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HrJobCategoryResource\Pages;
use App\Filament\Resources\HrJobCategoryResource\RelationManagers;
use App\Models\HrJobCategory;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class HrJobCategoryResource extends Resource
{
    protected static ?string $model = HrJobCategory::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Master Data HR';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('order_number')->required(),
Forms\Components\TextInput::make('created_by')->required(),
Forms\Components\TextInput::make('updated_by')->required(),
Forms\Components\TextInput::make('deleted_by')->required(),
Forms\Components\TextInput::make('parent_id')->required(),
Forms\Components\TextInput::make('parent')->required(),
Forms\Components\TextInput::make('name')->required(),
Forms\Components\TextInput::make('slug')->required(),
Forms\Components\TextInput::make('description')->required(),
Forms\Components\TextInput::make('updated_name')->required(),
Forms\Components\TextInput::make('deleted_name')->required(),
Forms\Components\TextInput::make('parent_path')->required(),
Forms\Components\TextInput::make('created_name')->required()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('order_number')->sortable()->searchable(),
Tables\Columns\TextColumn::make('created_by')->sortable()->searchable(),
Tables\Columns\TextColumn::make('updated_by')->sortable()->searchable(),
Tables\Columns\TextColumn::make('deleted_by')->sortable()->searchable(),
Tables\Columns\TextColumn::make('parent_id')->sortable()->searchable(),
Tables\Columns\TextColumn::make('parent')->sortable()->searchable(),
Tables\Columns\TextColumn::make('name')->sortable()->searchable(),
Tables\Columns\TextColumn::make('slug')->sortable()->searchable(),
Tables\Columns\TextColumn::make('description')->sortable()->searchable(),
Tables\Columns\TextColumn::make('updated_name')->sortable()->searchable(),
Tables\Columns\TextColumn::make('deleted_name')->sortable()->searchable(),
Tables\Columns\TextColumn::make('parent_path')->sortable()->searchable(),
Tables\Columns\TextColumn::make('created_name')->sortable()->searchable()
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
            'index' => Pages\ListHrJobCategories::route('/'),
            'create' => Pages\CreateHrJobCategory::route('/create'),
            'view' => Pages\ViewHrJobCategory::route('/{record}'),
            'edit' => Pages\EditHrJobCategory::route('/{record}/edit'),
        ];
    }
}
