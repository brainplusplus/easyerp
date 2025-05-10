<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ResCountryResource\Pages;
use App\Filament\Resources\ResCountryResource\RelationManagers;
use App\Models\Resources\ResCountry;
use App\Traits\Resources\GeneratesCleanModelLabel;
use App\Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use App\Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ResCountryResource extends Resource
{
    use GeneratesCleanModelLabel;

    protected static ?string $model = ResCountry::class;

    protected static ?string $navigationGroup = 'Configuration - Location';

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
                    ->maxLength(50),
                Forms\Components\TextInput::make('name_position')
                    ->required()
                    ->maxLength(6),
                Forms\Components\TextInput::make('phone_code')
                    ->tel()
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('vat_label')
                    ->maxLength(20),
                Forms\Components\TextInput::make('address_format')
                    ->maxLength(255),
                Forms\Components\Toggle::make('state_required')
                    ->required(),
                Forms\Components\Toggle::make('zip_required')
                    ->required(),
                Forms\Components\TextInput::make('currency_id'),
                Forms\Components\TextInput::make('currency_row'),
                Forms\Components\TextInput::make('numeric_code')
                    ->maxLength(5),
                Forms\Components\TextInput::make('capital')
                    ->maxLength(50),
                Forms\Components\TextInput::make('tld')
                    ->maxLength(5),
                Forms\Components\TextInput::make('region')
                    ->maxLength(25),
                Forms\Components\TextInput::make('subregion')
                    ->maxLength(25),
                Forms\Components\TextInput::make('nationality')
                    ->maxLength(50),
                Forms\Components\TextInput::make('date_format')
                    ->maxLength(30),
                Forms\Components\TextInput::make('time_format')
                    ->maxLength(30),
                Forms\Components\TextInput::make('date_format_excel')
                    ->maxLength(30),
                Forms\Components\TextInput::make('time_format_excel')
                    ->maxLength(30),
                Forms\Components\Textarea::make('timezone_ids')
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('timezone_rows'),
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
                Tables\Columns\TextColumn::make('name_position')
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone_code')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('vat_label')
                    ->searchable(),
                Tables\Columns\TextColumn::make('address_format')
                    ->searchable(),
                Tables\Columns\IconColumn::make('state_required')
                    ->boolean(),
                Tables\Columns\IconColumn::make('zip_required')
                    ->boolean(),
                Tables\Columns\TextColumn::make('currency_id'),
                Tables\Columns\TextColumn::make('numeric_code')
                    ->searchable(),
                Tables\Columns\TextColumn::make('capital')
                    ->searchable(),
                Tables\Columns\TextColumn::make('tld')
                    ->searchable(),
                Tables\Columns\TextColumn::make('region')
                    ->searchable(),
                Tables\Columns\TextColumn::make('subregion')
                    ->searchable(),
                Tables\Columns\TextColumn::make('nationality')
                    ->searchable(),
                Tables\Columns\TextColumn::make('date_format')
                    ->searchable(),
                Tables\Columns\TextColumn::make('time_format')
                    ->searchable(),
                Tables\Columns\TextColumn::make('date_format_excel')
                    ->searchable(),
                Tables\Columns\TextColumn::make('time_format_excel')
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
            'index' => Pages\ListResCountries::route('/'),
            'create' => Pages\CreateResCountry::route('/create'),
            'view' => Pages\ViewResCountry::route('/{record}'),
            'edit' => Pages\EditResCountry::route('/{record}/edit'),
        ];
    }
}
