<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ResLanguageResource\Pages;
use App\Filament\Resources\ResLanguageResource\RelationManagers;
use App\Models\Resources\ResLanguage;
use App\Traits\Resources\GeneratesCleanModelLabel;
use App\Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use App\Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ResLanguageResource extends Resource
{
    use GeneratesCleanModelLabel;

    protected static ?string $model = ResLanguage::class;

    protected static ?string $navigationGroup = 'Configuration - Translations';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('code')
                    ->required()
                    ->maxLength(10),
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(50),
                Forms\Components\TextInput::make('keyword')
                    ->maxLength(100),
                Forms\Components\TextInput::make('locale_code')
                    ->maxLength(10),
                Forms\Components\TextInput::make('direction')
                    ->maxLength(3),
                Forms\Components\TextInput::make('date_format')
                    ->maxLength(30),
                Forms\Components\TextInput::make('time_format')
                    ->maxLength(30),
                Forms\Components\TextInput::make('week_start')
                    ->numeric(),
                Forms\Components\TextInput::make('grouping'),
                Forms\Components\TextInput::make('decimal_point')
                    ->maxLength(1),
                Forms\Components\TextInput::make('thousands_sep')
                    ->maxLength(1),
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
                Tables\Columns\TextColumn::make('keyword')
                    ->searchable(),
                Tables\Columns\TextColumn::make('locale_code')
                    ->searchable(),
                Tables\Columns\TextColumn::make('direction')
                    ->searchable(),
                Tables\Columns\TextColumn::make('date_format')
                    ->searchable(),
                Tables\Columns\TextColumn::make('time_format')
                    ->searchable(),
                Tables\Columns\TextColumn::make('week_start')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('decimal_point')
                    ->searchable(),
                Tables\Columns\TextColumn::make('thousands_sep')
                    ->searchable(),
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
            'index' => Pages\ListResLanguages::route('/'),
            'create' => Pages\CreateResLanguage::route('/create'),
            'view' => Pages\ViewResLanguage::route('/{record}'),
            'edit' => Pages\EditResLanguage::route('/{record}/edit'),
        ];
    }
}
