<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ResLocationResource\Pages;
use App\Filament\Resources\ResLocationResource\RelationManagers;
use App\Helpers\FilamentComponentHelper;
use App\Helpers\FileHelper;
use App\Helpers\TenancyHelper;
use App\Models\Resources\ResCompany;
use App\Models\Resources\ResCountry;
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

    protected static ?string $navigationGroup = 'Configuration - Company';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')->required(),
                Forms\Components\FileUpload::make('photo_url')
                    ->enableDownload()
                    ->enableOpen()
                    ->acceptedFileTypes(FileHelper::getAllAcceptedFileTypes())
                    ->disk(env('FILAMENT_FILESYSTEM_DISK', 's3'))->directory('photos')
//                ->visibility('publico')
//                ->afterStateUpdated(function ($state){
////                    dd($state);
//                })
                    ->previewView(),
                ...FilamentComponentHelper::generateSelectJsonForms(field: 'country', label: 'Country', model: ResCountry::class, model_label: 'name', is_required: true),
                ...FilamentComponentHelper::generateSelectJsonForms(field: 'company', label: 'Company', model: TenancyHelper::addWhereCurrentCompany(ResCompany::class, 'id'), model_label: 'name', is_required: true),
                ...FilamentComponentHelper::generateAdministrativeAddress(isRequired: false),

                Forms\Components\TextInput::make('longitude')->required(),
                Forms\Components\TextInput::make('latitude')->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('address')->sortable()->searchable(),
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
