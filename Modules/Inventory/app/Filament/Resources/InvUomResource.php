<?php

namespace Modules\Inventory\Filament\Resources;

use App\Helpers\FilamentComponentHelper;
use App\Helpers\TenancyHelper;
use Modules\Inventory\Filament\Resources\InvUomResource\Pages;
use Modules\Inventory\Filament\Resources\InvUomResource\RelationManagers;
use Modules\Inventory\Models\InvUom;
use App\Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use App\Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Modules\Inventory\Models\InvUomCategory;

class InvUomResource extends Resource
{
    protected static ?string $model = InvUom::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?int $navigationSort = 1;
    protected static ?string $label = 'UOM';

    protected static ?string $navigationLabel = 'UOM';

    protected static ?string $navigationGroup = 'Configuration - UOM';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                ...FilamentComponentHelper::generateSelectJsonForms(field: 'uom_category', label: 'UOM Category', model: TenancyHelper::addWhereCurrentCompany(InvUomCategory::class), model_label: 'name'),
                Forms\Components\TextInput::make('code')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('measure_type')
                    ->maxLength(255),
                Forms\Components\TextInput::make('ratio')
                    ->numeric(),
                Forms\Components\TextInput::make('precision')
                    ->numeric(),
                Forms\Components\Toggle::make('is_active'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->searchable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('measure_type')
                    ->searchable(),
                Tables\Columns\TextColumn::make('ratio')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('precision')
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
            'index' => Pages\ListInvUoms::route('/'),
            'create' => Pages\CreateInvUom::route('/create'),
            'edit' => Pages\EditInvUom::route('/{record}/edit'),
        ];
    }
}
