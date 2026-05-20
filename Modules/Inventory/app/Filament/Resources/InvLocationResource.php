<?php

namespace Modules\Inventory\Filament\Resources;

use App\Filament\Forms\Components\Select;
use App\Helpers\FilamentComponentHelper;
use App\Helpers\TenancyHelper;
use Modules\Inventory\Filament\Resources\InvLocationResource\Pages;
use Modules\Inventory\Filament\Resources\InvLocationResource\RelationManagers;
use Modules\Inventory\Models\InvLocation;
use App\Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use App\Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Modules\Inventory\Models\InvUomCategory;
use Modules\Inventory\Models\InvWarehouse;

class InvLocationResource extends Resource
{
    protected static ?string $model = InvLocation::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?int $navigationSort = 2;
    protected static ?string $label = 'Location';

    protected static ?string $navigationLabel = 'Location';

    protected static ?string $navigationGroup = 'Configuration - Warehouse & Location';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
                ...FilamentComponentHelper::generateSelectJsonForms(field: 'parent', label: 'Parent', model: TenancyHelper::addWhereCurrentCompany(self::$model::query()->whereNot('is_bin_location', true)), model_label: 'complete_name'),
                Forms\Components\Select::make('type')
                    ->options([
                        'supplier' => 'Vendor Location',
                        'view' => 'View',
                        'internal' => 'Internal Location',
                        'customer' => 'Customer Location',
                        'inventory' => 'Inventory Loss',
                        'production' => 'Production',
                        'usage' => 'Usage',
                        'repair' => 'Repair',
                        'transit' => 'Transit Location',
                    ])
                    ->reactive(),
                Forms\Components\Toggle::make('is_bin_location')->hidden(fn($get) => $get('type') !== 'internal'),
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->rule(fn($get) => $get('type') === 'internal' && $get('is_bin_location')
                        ? ['regex:/^\d{2}[A-Za-z]\d{2}[A-Za-z]$/']
                        : []
                    )
                    ->helperText('6 karakter: dua angka, satu huruf, dua angka, satu huruf (contoh: 12A34B) jika type adalah Internal Location.')
                    ->maxLength(255),

                ...FilamentComponentHelper::generateSelectJsonForms(field: 'warehouse', label: 'Warehouse', model: TenancyHelper::addWhereCurrentCompany(InvWarehouse::class), model_label: 'name',
                    callbackSelect: function (Select $select, $get) {
                        $select->required(function ($get) {
                            return $get('type') == "internal";
                        });
                    },
                ),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('complete_name')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\SelectColumn::make('type')
                    ->options([
                        'supplier' => 'Vendor Location',
                        'view' => 'View',
                        'internal' => 'Internal Location',
                        'customer' => 'Customer Location',
                        'inventory' => 'Inventory Loss',
                        'production' => 'Production',
                        'usage' => 'Usage',
                        'repair' => 'Repair',
                        'transit' => 'Transit Location',
                    ])
                    ->sortable()
                    ->disabled()
                    ->searchable(),
                Tables\Columns\TextColumn::make('warehouse_row.name')
                    ->sortable()
                    ->label('Warehouse'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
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
            'index' => Pages\ListInvLocations::route('/'),
            'create' => Pages\CreateInvLocation::route('/create'),
            'edit' => Pages\EditInvLocation::route('/{record}/edit'),
        ];
    }
}
