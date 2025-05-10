<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ResBankResource\Pages;
use App\Filament\Resources\ResBankResource\RelationManagers;
use App\Models\Resources\ResBank;
use App\Traits\Resources\GeneratesCleanModelLabel;
use App\Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use App\Filament\Tables;
use Filament\Tables\Table;

class ResBankResource extends Resource
{
    use GeneratesCleanModelLabel;

    protected static ?string $model = ResBank::class;

    protected static ?string $navigationGroup = 'Configuration - Bank & Currency';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('country_id')->required(),
Forms\Components\TextInput::make('country_row')->required(),
Forms\Components\TextInput::make('currency_id')->required(),
Forms\Components\TextInput::make('currency_row')->required(),
Forms\Components\TextInput::make('code')->required(),
Forms\Components\TextInput::make('swift_code')->required(),
Forms\Components\TextInput::make('name')->required(),
Forms\Components\TextInput::make('img_logo')->required(),
Forms\Components\TextInput::make('website')->required()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('country_id')->sortable()->searchable(),
Tables\Columns\TextColumn::make('country_row')->sortable()->searchable(),
Tables\Columns\TextColumn::make('currency_id')->sortable()->searchable(),
Tables\Columns\TextColumn::make('currency_row')->sortable()->searchable(),
Tables\Columns\TextColumn::make('code')->sortable()->searchable(),
Tables\Columns\TextColumn::make('swift_code')->sortable()->searchable(),
Tables\Columns\TextColumn::make('name')->sortable()->searchable(),
Tables\Columns\TextColumn::make('img_logo')->sortable()->searchable(),
Tables\Columns\TextColumn::make('website')->sortable()->searchable()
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
            'index' => Pages\ListResBanks::route('/'),
            'create' => Pages\CreateResBank::route('/create'),
            'view' => Pages\ViewResBank::route('/{record}'),
            'edit' => Pages\EditResBank::route('/{record}/edit'),
        ];
    }
}
