<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InvItemCategoryResource\Pages;
use App\Filament\Resources\InvItemCategoryResource\RelationManagers;
use App\Models\InvItemCategory;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class InvItemCategoryResource extends Resource
{
    protected static ?string $model = InvItemCategory::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Master Data Inventory';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('parent_id')->required(),
Forms\Components\TextInput::make('parent')->required(),
Forms\Components\TextInput::make('parent_path')->required(),
Forms\Components\TextInput::make('code')->required(),
Forms\Components\TextInput::make('name')->required()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('parent_id')->sortable()->searchable(),
Tables\Columns\TextColumn::make('parent')->sortable()->searchable(),
Tables\Columns\TextColumn::make('parent_path')->sortable()->searchable(),
Tables\Columns\TextColumn::make('code')->sortable()->searchable(),
Tables\Columns\TextColumn::make('name')->sortable()->searchable()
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
            'index' => Pages\ListInvItemCategories::route('/'),
            'create' => Pages\CreateInvItemCategory::route('/create'),
            'view' => Pages\ViewInvItemCategory::route('/{record}'),
            'edit' => Pages\EditInvItemCategory::route('/{record}/edit'),
        ];
    }
}
