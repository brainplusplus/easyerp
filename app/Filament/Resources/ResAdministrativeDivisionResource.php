<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ResAdministrativeDivisionResource\Pages;
use App\Filament\Resources\ResAdministrativeDivisionResource\RelationManagers;
use App\Models\Resources\ResAdministrativeDivision;
use App\Traits\Resources\GeneratesCleanModelLabel;
use App\Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use App\Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ResAdministrativeDivisionResource extends Resource
{
    use GeneratesCleanModelLabel;

    protected static ?string $model = ResAdministrativeDivision::class;

    protected static ?string $navigationGroup = 'Configuration - Location';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(100),
                Forms\Components\TextInput::make('country_id'),
                Forms\Components\TextInput::make('country_code')
                    ->maxLength(5),
                Forms\Components\TextInput::make('country_name')
                    ->maxLength(50),
                Forms\Components\TextInput::make('code')
                    ->required()
                    ->maxLength(25),
                Forms\Components\TextInput::make('area_code')
                    ->required()
                    ->maxLength(25),
                Forms\Components\TextInput::make('parent_id'),
                Forms\Components\TextInput::make('parent_code')
                    ->maxLength(25),
                Forms\Components\TextInput::make('parent_area_code')
                    ->maxLength(25),
                Forms\Components\TextInput::make('parent_name')
                    ->maxLength(100),
                Forms\Components\TextInput::make('level')
                    ->required()
                    ->numeric()
                    ->default(1),
                Forms\Components\TextInput::make('level_type')
                    ->maxLength(255),
                Forms\Components\TextInput::make('level_name')
                    ->maxLength(255),
                Forms\Components\TextInput::make('zip_code')
                    ->maxLength(255),
                Forms\Components\TextInput::make('latitude')
                    ->numeric(),
                Forms\Components\TextInput::make('longitude')
                    ->numeric(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID'),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('country_id'),
                Tables\Columns\TextColumn::make('country_code')
                    ->searchable(),
                Tables\Columns\TextColumn::make('country_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('code')
                    ->searchable(),
                Tables\Columns\TextColumn::make('area_code')
                    ->searchable(),
                Tables\Columns\TextColumn::make('parent_id'),
                Tables\Columns\TextColumn::make('parent_code')
                    ->searchable(),
                Tables\Columns\TextColumn::make('parent_area_code')
                    ->searchable(),
                Tables\Columns\TextColumn::make('parent_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('level')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('level_type')
                    ->searchable(),
                Tables\Columns\TextColumn::make('level_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('zip_code')
                    ->searchable(),
                Tables\Columns\TextColumn::make('latitude')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('longitude')
                    ->numeric()
                    ->sortable(),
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
            'index' => Pages\ListResAdministrativeDivisions::route('/'),
            'create' => Pages\CreateResAdministrativeDivision::route('/create'),
            'view' => Pages\ViewResAdministrativeDivision::route('/{record}'),
            'edit' => Pages\EditResAdministrativeDivision::route('/{record}/edit'),
        ];
    }
}
