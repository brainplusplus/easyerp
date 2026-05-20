<?php

namespace Modules\Inventory\Filament\Resources;

use Modules\Inventory\Filament\Resources\InvStockClassResource\Pages;
use Modules\Inventory\Filament\Resources\InvStockClassResource\RelationManagers;
use Modules\Inventory\Models\InvStockClass;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class InvStockClassResource extends Resource
{
    protected static ?string $model = InvStockClass::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?int $navigationSort = 9;
    protected static ?string $label = 'Stock Class';

    protected static ?string $navigationLabel = 'Stock Class';

    protected static ?string $navigationGroup = 'Configuration - Item';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
                Forms\Components\TextInput::make('code')
                    ->maxLength(255),
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('description')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //
                Tables\Columns\TextColumn::make('code')
                    ->searchable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('description')
                    ->searchable(),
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
            'index' => Pages\ListInvStockClasses::route('/'),
            'create' => Pages\CreateInvStockClass::route('/create'),
            'edit' => Pages\EditInvStockClass::route('/{record}/edit'),
        ];
    }
}
