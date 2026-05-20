<?php

namespace Modules\Inventory\Filament\Resources;

use Modules\Inventory\Filament\Resources\InvBrandResource\Pages;
use Modules\Inventory\Filament\Resources\InvBrandResource\RelationManagers;
use Modules\Inventory\Models\InvBrand;
use App\Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use App\Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class InvBrandResource extends Resource
{
    protected static ?string $model = InvBrand::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?int $navigationSort = 1;
    protected static ?string $label = 'Brand';

    protected static ?string $navigationLabel = 'Brand';

    protected static ?string $navigationGroup = 'Configuration - Item';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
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
            'index' => Pages\ListInvBrands::route('/'),
            'create' => Pages\CreateInvBrand::route('/create'),
            'edit' => Pages\EditInvBrand::route('/{record}/edit'),
        ];
    }
}
