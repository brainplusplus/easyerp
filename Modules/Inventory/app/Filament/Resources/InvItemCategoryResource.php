<?php

namespace Modules\Inventory\Filament\Resources;

use App\Helpers\FilamentComponentHelper;
use App\Helpers\TenancyHelper;
use Modules\Inventory\Filament\Resources\InvItemCategoryResource\Pages;
use Modules\Inventory\Filament\Resources\InvItemCategoryResource\RelationManagers;
use Modules\Inventory\Models\InvItemCategory;
use App\Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use App\Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class InvItemCategoryResource extends Resource
{
    protected static ?string $model = InvItemCategory::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?int $navigationSort = 4;
    protected static ?string $label = 'Item Category';

    protected static ?string $navigationLabel = 'Item Category';

    protected static ?string $navigationGroup = 'Configuration - Item';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('code')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                ...FilamentComponentHelper::generateSelectJsonForms(field: 'parent', label: 'Parent', model: TenancyHelper::addWhereCurrentCompany(self::$model), model_label: 'complete_name'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('parent_row.name')
                    ->label('Parent'),
                Tables\Columns\TextColumn::make('code')
                    ->searchable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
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
            'index' => Pages\ListInvItemCategories::route('/'),
            'create' => Pages\CreateInvItemCategory::route('/create'),
            'edit' => Pages\EditInvItemCategory::route('/{record}/edit'),
        ];
    }
}
