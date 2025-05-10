<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ResCurrencyResource\Pages;
use App\Filament\Resources\ResCurrencyResource\RelationManagers;
use App\Models\Resources\ResCurrency;
use App\Traits\Resources\GeneratesCleanModelLabel;
use App\Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use App\Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ResCurrencyResource extends Resource
{
    use GeneratesCleanModelLabel;

    protected static ?string $model = ResCurrency::class;

    protected static ?string $navigationGroup = 'Configuration - Bank & Currency';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('code')
                    ->required()
                    ->maxLength(5),
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(100),
                Forms\Components\TextInput::make('symbol')
                    ->maxLength(5),
                Forms\Components\TextInput::make('position')
                    ->maxLength(6),
                Forms\Components\TextInput::make('currency_unit_label')
                    ->maxLength(100),
                Forms\Components\TextInput::make('currency_subunit_label')
                    ->maxLength(100),
                Forms\Components\TextInput::make('number_format')
                    ->maxLength(30),
                Forms\Components\TextInput::make('decimal_point')
                    ->maxLength(1),
                Forms\Components\TextInput::make('thousands_sep')
                    ->maxLength(1),
                Forms\Components\TextInput::make('decimal_places')
                    ->numeric(),
                Forms\Components\TextInput::make('rounding')
                    ->numeric(),
                Forms\Components\Toggle::make('is_active')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID'),
                Tables\Columns\TextColumn::make('code')
                    ->searchable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('symbol')
                    ->searchable(),
                Tables\Columns\TextColumn::make('position')
                    ->searchable(),
                Tables\Columns\TextColumn::make('currency_unit_label')
                    ->searchable(),
                Tables\Columns\TextColumn::make('currency_subunit_label')
                    ->searchable(),
                Tables\Columns\TextColumn::make('number_format')
                    ->searchable(),
                Tables\Columns\TextColumn::make('decimal_point')
                    ->searchable(),
                Tables\Columns\TextColumn::make('thousands_sep')
                    ->searchable(),
                Tables\Columns\TextColumn::make('decimal_places')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('rounding')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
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
            'index' => Pages\ListResCurrencies::route('/'),
            'create' => Pages\CreateResCurrency::route('/create'),
            'view' => Pages\ViewResCurrency::route('/{record}'),
            'edit' => Pages\EditResCurrency::route('/{record}/edit'),
        ];
    }
}
