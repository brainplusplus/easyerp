<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ResTableResource\Pages;
use App\Filament\Resources\ResTableResource\RelationManagers;
use App\Models\Resources\ResTable;
use App\Traits\Resources\GeneratesCleanModelLabel;
use App\Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use App\Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ResTableResource extends Resource
{
    use GeneratesCleanModelLabel;

    protected static ?string $model = ResTable::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'System';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('module')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('comment')
                    ->maxLength(255),
                Forms\Components\Toggle::make('timestamps'),
                Forms\Components\Toggle::make('soft_deletes'),
                Forms\Components\Toggle::make('migrated'),
                Forms\Components\Toggle::make('generated'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('module')
                    ->searchable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('comment')
                    ->searchable(),
                Tables\Columns\IconColumn::make('timestamps')
                    ->boolean(),
                Tables\Columns\IconColumn::make('soft_deletes')
                    ->boolean(),
                Tables\Columns\IconColumn::make('migrated')
                    ->boolean(),
                Tables\Columns\IconColumn::make('generated')
                    ->boolean(),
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
            'index' => Pages\ListResTables::route('/'),
            'create' => Pages\CreateResTable::route('/create'),
            'view' => Pages\ViewResTable::route('/{record}'),
            'edit' => Pages\EditResTable::route('/{record}/edit'),
        ];
    }
}
