<?php

namespace Modules\Inventory\Filament\Resources;

use App\Helpers\FilamentComponentHelper;
use Modules\Inventory\Filament\Resources\InvItemAlternativeResource\Pages;
use Modules\Inventory\Filament\Resources\InvItemAlternativeResource\RelationManagers;
use Modules\Inventory\Models\InvItemAlternative;
use App\Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use App\Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class InvItemAlternativeResource extends Resource
{
    protected static ?string $model = InvItemAlternative::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?int $navigationSort = 5;
    protected static ?string $label = 'Item Alternative';

    protected static ?string $navigationLabel = 'Item Alternative';

    protected static ?string $navigationGroup = 'Configuration - Item';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                ...FilamentComponentHelper::generateCodeByName(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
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
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListInvItemAlternatives::route('/'),
            'create' => Pages\CreateInvItemAlternative::route('/create'),
            'edit' => Pages\EditInvItemAlternative::route('/{record}/edit'),
        ];
    }
}
