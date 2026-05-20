<?php

namespace Modules\Accounting\Filament\Resources;

use App\Helpers\FilamentComponentHelper;
use App\Helpers\TenancyHelper;
use App\Models\Resources\ResBranch;
use App\Models\Resources\ResCompany;
use Modules\Accounting\Filament\Resources\AccAssetResource\Pages;
use Modules\Accounting\Filament\Resources\AccAssetResource\RelationManagers;
use Modules\Accounting\Models\AccAsset;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Modules\Accounting\Models\AccAssetCategory;

class AccAssetResource extends Resource
{
    protected static ?string $model = AccAsset::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?int $navigationSort = 2;
    protected static ?string $label = 'Asset';
    protected static ?string $navigationLabel = 'Asset';

    protected static ?string $navigationGroup = 'Asset & Category';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                ...FilamentComponentHelper::generateSelectJsonForms(field: 'branch', label: 'Site', model: TenancyHelper::addWhereCurrentCompany(ResBranch::class), model_label: 'name', is_required: true),
                ...FilamentComponentHelper::generateSelectJsonForms(field: 'asset_category', label: 'Asset Category', model: TenancyHelper::addWhereCurrentCompany(AccAssetCategory::class), model_label: 'name', is_required: true),

                Forms\Components\TextInput::make('code')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('hm_odo_meter')
                    ->numeric()
                    ->default(0)
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('branch_row.name'),
                Tables\Columns\TextColumn::make('asset_category_row.name'),
                Tables\Columns\TextColumn::make('code')
                    ->searchable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('hm_odo_meter')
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
            'index' => Pages\ListAccAssets::route('/'),
            'create' => Pages\CreateAccAsset::route('/create'),
            'edit' => Pages\EditAccAsset::route('/{record}/edit'),
        ];
    }
}
