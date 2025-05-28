<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ResDocumentTypeResource\Pages;
use App\Filament\Resources\ResDocumentTypeResource\RelationManagers;
use App\Models\Resources\ResDocumentType;
use App\Traits\Resources\GeneratesCleanModelLabel;
use App\Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use App\Filament\Tables;
use Filament\Tables\Table;

class ResDocumentTypeResource extends Resource
{
    use GeneratesCleanModelLabel;

    protected static ?string $model = ResDocumentType::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Configuration - Others';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
Forms\Components\TextInput::make('module_name')->required(),
Forms\Components\TextInput::make('model_name')->required(),
Forms\Components\TextInput::make('table_name')->required(),
Forms\Components\TextInput::make('name')->required(),
Forms\Components\TextInput::make('description')->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

Tables\Columns\TextColumn::make('module_name')->sortable()->searchable(),
Tables\Columns\TextColumn::make('model_name')->sortable()->searchable(),
Tables\Columns\TextColumn::make('table_name')->sortable()->searchable(),
Tables\Columns\TextColumn::make('name')->sortable()->searchable(),
Tables\Columns\TextColumn::make('description')->sortable()->searchable(),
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
            'index' => Pages\ListResDocumentTypes::route('/'),
            'create' => Pages\CreateResDocumentType::route('/create'),
            'view' => Pages\ViewResDocumentType::route('/{record}'),
            'edit' => Pages\EditResDocumentType::route('/{record}/edit'),
        ];
    }
}
