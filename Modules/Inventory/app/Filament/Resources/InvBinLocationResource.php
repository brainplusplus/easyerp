<?php

namespace Modules\Inventory\Filament\Resources;

use App\Helpers\AlertHelper;
use App\Helpers\FilamentComponentHelper;
use App\Helpers\TenancyHelper;
use Carbon\Carbon;
use Modules\Inventory\Filament\Resources\InvBinLocationResource\Pages;
use Modules\Inventory\Filament\Resources\InvBinLocationResource\RelationManagers;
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

class InvBinLocationResource extends Resource
{
    protected static ?string $model = InvLocation::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?int $navigationSort = 3;
    protected static ?string $label = 'Bin Location';

    protected static ?string $navigationLabel = 'Bin Location';

    protected static ?string $navigationGroup = 'Configuration - Warehouse & Location';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
                ...FilamentComponentHelper::generateSelectJsonForms(field: 'parent', label: 'Parent', model: TenancyHelper::addWhereCurrentCompany(self::$model::query()->where('type', 'internal')->where('is_bin_location',false)), model_label: 'complete_name', is_required: true,
                    callbackAfterStateHydrated: function ($state, $get, $set) {
//                             AlertHelper::success(message: $state ?? 'Ksg');
                            $parentLocation = InvLocation::find($state);
                            if ($parentLocation) {
                                $set('warehouse_id', $parentLocation->warehouse_id);
                                $set('warehouse_row', $parentLocation->warehouse_row);
                            }
                    },
                    callbackAfterStateUpdated: function ($state, $get, $set) {
//                        AlertHelper::success(message: $state ?? 'Kosong2');
                        $parentLocation = InvLocation::find($state);
                        if ($parentLocation) {
                            $set('warehouse_id', $parentLocation->warehouse_id);
                            $set('warehouse_row', $parentLocation->warehouse_row);
                        }
                    }
                ),
                Forms\Components\Hidden::make('type')->default('internal'),
                Forms\Components\Hidden::make('is_bin_location')->default(true),
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->rule(['regex:/^\d{2}[A-Za-z]\d{2}[A-Za-z]$/'])
                    ->helperText('6 karakter: dua angka, satu huruf, dua angka, satu huruf (contoh: 12A34B) jika type adalah Internal Location.')
                    ->maxLength(255),
                Forms\Components\Hidden::make('warehouse_id'),
                Forms\Components\Hidden::make('warehouse_row'),
//                ...FilamentComponentHelper::generateSelectJsonForms(field: 'warehouse', label: 'Warehouse', model: TenancyHelper::addWhereCurrentCompany(InvWarehouse::class), model_label: 'name', is_required: true),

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
            ->modifyQueryUsing(function (Builder $query) {
                return $query->where('is_bin_location', true);
            })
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
            'index' => Pages\ListInvBinLocations::route('/'),
            'create' => Pages\CreateInvBinLocation::route('/create'),
            'edit' => Pages\EditInvBinLocation::route('/{record}/edit'),
        ];
    }
}
