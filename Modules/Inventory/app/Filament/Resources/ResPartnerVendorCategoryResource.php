<?php

namespace Modules\Inventory\Filament\Resources;

use App\Models\Resources\ResPartnerCategory;
use Modules\Inventory\Filament\Resources\ResPartnerVendorCategoryResource\Pages;
use Modules\Inventory\Filament\Resources\ResPartnerVendorCategoryResource\RelationManagers;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ResPartnerVendorCategoryResource extends Resource
{
    protected static ?string $model = ResPartnerCategory::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?int $navigationSort = 11;
    protected static ?string $label = 'Vendor Category';

    protected static ?string $navigationLabel = 'Vendor Category';

    protected static ?string $navigationGroup = 'Configuration - Item';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->maxLength(255)->required(),
                Forms\Components\Textarea::make('description')
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('description')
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
            'index' => Pages\ListResPartnerVendorCategories::route('/'),
            'create' => Pages\CreateResPartnerVendorCategory::route('/create'),
            'edit' => Pages\EditResPartnerVendorCategory::route('/{record}/edit'),
        ];
    }
}
