<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InvUomResource\Pages;
use App\Filament\Resources\InvUomResource\RelationManagers;
use App\Models\InvUom;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class InvUomResource extends Resource
{
    protected static ?string $model = InvUom::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Master Data Inventory';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('uom_category_id')->required(),
Forms\Components\TextInput::make('uom_category')->required(),
Forms\Components\TextInput::make('factor')->required(),
Forms\Components\TextInput::make('rounding')->required(),
Forms\Components\TextInput::make('is_active')->required(),
Forms\Components\TextInput::make('code')->required(),
Forms\Components\TextInput::make('name')->required(),
Forms\Components\TextInput::make('type')->required()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('uom_category_id')->sortable()->searchable(),
Tables\Columns\TextColumn::make('uom_category')->sortable()->searchable(),
Tables\Columns\TextColumn::make('factor')->sortable()->searchable(),
Tables\Columns\TextColumn::make('rounding')->sortable()->searchable(),
Tables\Columns\TextColumn::make('is_active')->sortable()->searchable(),
Tables\Columns\TextColumn::make('code')->sortable()->searchable(),
Tables\Columns\TextColumn::make('name')->sortable()->searchable(),
Tables\Columns\TextColumn::make('type')->sortable()->searchable()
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
            'index' => Pages\ListInvUoms::route('/'),
            'create' => Pages\CreateInvUom::route('/create'),
            'view' => Pages\ViewInvUom::route('/{record}'),
            'edit' => Pages\EditInvUom::route('/{record}/edit'),
        ];
    }
}
