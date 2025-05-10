<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ResLocationResource\Pages;
use App\Filament\Resources\ResLocationResource\RelationManagers;
use App\Models\Resources\ResLocation;
use App\Traits\Resources\GeneratesCleanModelLabel;
use App\Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use App\Filament\Tables;
use Filament\Tables\Table;

class ResLocationResource extends Resource
{
    use GeneratesCleanModelLabel;

    protected static ?string $model = ResLocation::class;

    protected static ?string $navigationGroup = 'Configuration - Location';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('longitude')->required(),
                Forms\Components\TextInput::make('created_by')->required(),
                Forms\Components\TextInput::make('city_row')->required(),
                Forms\Components\TextInput::make('updated_by')->required(),
                Forms\Components\TextInput::make('sub_district_id')->required(),
                Forms\Components\TextInput::make('deleted_by')->required(),
                Forms\Components\TextInput::make('sub_district_row')->required(),
                Forms\Components\TextInput::make('village_id')->required(),
                Forms\Components\TextInput::make('village_row')->required(),
//                Forms\Components\TextInput::make('administrative_divisions')->required(),
                Forms\Components\TextInput::make('country_id')->required(),
                Forms\Components\TextInput::make('country_row')->required(),
                Forms\Components\TextInput::make('state_id')->required(),
                Forms\Components\TextInput::make('state_row')->required(),
                Forms\Components\TextInput::make('city_id')->required(),
                Forms\Components\TextInput::make('latitude')->required(),
                Forms\Components\TextInput::make('deleted_name')->required(),
                Forms\Components\TextInput::make('name')->required(),
                Forms\Components\TextInput::make('img_photo')->required(),
                Forms\Components\TextInput::make('address')->required(),
                Forms\Components\TextInput::make('address_line_2')->required(),
                Forms\Components\TextInput::make('postal_code')->required(),
                Forms\Components\TextInput::make('neighborhood_code')->required(),
                Forms\Components\TextInput::make('type')->required(),
                Forms\Components\TextInput::make('created_name')->required(),
                Forms\Components\TextInput::make('updated_name')->required()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('longitude')->sortable()->searchable(),
Tables\Columns\TextColumn::make('created_by')->sortable()->searchable(),
Tables\Columns\TextColumn::make('city_row')->sortable()->searchable(),
Tables\Columns\TextColumn::make('updated_by')->sortable()->searchable(),
Tables\Columns\TextColumn::make('sub_district_id')->sortable()->searchable(),
Tables\Columns\TextColumn::make('deleted_by')->sortable()->searchable(),
Tables\Columns\TextColumn::make('sub_district_row')->sortable()->searchable(),
Tables\Columns\TextColumn::make('village_id')->sortable()->searchable(),
Tables\Columns\TextColumn::make('village_row')->sortable()->searchable(),
//Tables\Columns\TextColumn::make('administrative_divisions')->sortable()->searchable(),
Tables\Columns\TextColumn::make('country_id')->sortable()->searchable(),
Tables\Columns\TextColumn::make('country')->sortable()->searchable(),
Tables\Columns\TextColumn::make('state_id')->sortable()->searchable(),
Tables\Columns\TextColumn::make('state_row')->sortable()->searchable(),
Tables\Columns\TextColumn::make('city_id')->sortable()->searchable(),
Tables\Columns\TextColumn::make('latitude')->sortable()->searchable(),
Tables\Columns\TextColumn::make('deleted_name')->sortable()->searchable(),
Tables\Columns\TextColumn::make('name')->sortable()->searchable(),
Tables\Columns\TextColumn::make('img_photo')->sortable()->searchable(),
Tables\Columns\TextColumn::make('address')->sortable()->searchable(),
Tables\Columns\TextColumn::make('address_line_2')->sortable()->searchable(),
Tables\Columns\TextColumn::make('postal_code')->sortable()->searchable(),
Tables\Columns\TextColumn::make('neighborhood_code')->sortable()->searchable(),
Tables\Columns\TextColumn::make('type')->sortable()->searchable(),
Tables\Columns\TextColumn::make('created_name')->sortable()->searchable(),
Tables\Columns\TextColumn::make('updated_name')->sortable()->searchable()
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
            'index' => Pages\ListResLocations::route('/'),
            'create' => Pages\CreateResLocation::route('/create'),
            'view' => Pages\ViewResLocation::route('/{record}'),
            'edit' => Pages\EditResLocation::route('/{record}/edit'),
        ];
    }
}
