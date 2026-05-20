<?php

namespace Modules\Inventory\Filament\Resources;

use Modules\Inventory\Filament\Resources\InvStorageCategoryResource\Pages;
use Modules\Inventory\Filament\Resources\InvStorageCategoryResource\RelationManagers;
use Modules\Inventory\Models\InvStorageCategory;
use App\Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use App\Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class InvStorageCategoryResource extends Resource
{
    protected static ?string $model = InvStorageCategory::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?int $navigationSort = 2;
    protected static ?string $label = 'Storage Category';

    protected static ?string $navigationLabel = 'Strorage Category';

    protected static ?string $navigationGroup = 'Configuration - Item';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('emergency_relation')->options([
                    'empty' => 'If the location is empty',
                    'same' => 'If all product is are same',
                    'mixed' => 'Allow mixed products',
                ])->default('mixed'),
                Forms\Components\TextInput::make('max_weight')
                    ->numeric()
                    ->default(0)
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('max_weight')
                    ->searchable(),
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
            'index' => Pages\ListInvStorageCategories::route('/'),
            'create' => Pages\CreateInvStorageCategory::route('/create'),
            'edit' => Pages\EditInvStorageCategory::route('/{record}/edit'),
        ];
    }
}
