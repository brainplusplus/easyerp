<?php

namespace Modules\Inventory\Filament\Resources;

use Modules\Inventory\Filament\Resources\InvItemAttributeResource\Pages;
use Modules\Inventory\Filament\Resources\InvItemAttributeResource\RelationManagers;
use Modules\Inventory\Models\InvItemAttribute;
use App\Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use App\Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class InvItemAttributeResource extends Resource
{
    protected static ?string $model = InvItemAttribute::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?int $navigationSort = 6;
    protected static ?string $label = 'Item Attribute';

    protected static ?string $navigationLabel = 'Item Attribute';

    protected static ?string $navigationGroup = 'Configuration - Item';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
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
            'index' => Pages\ListInvItemAttributes::route('/'),
            'create' => Pages\CreateInvItemAttribute::route('/create'),
            'edit' => Pages\EditInvItemAttribute::route('/{record}/edit'),
        ];
    }
}
