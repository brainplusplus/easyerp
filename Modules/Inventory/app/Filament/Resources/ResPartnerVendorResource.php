<?php

namespace Modules\Inventory\Filament\Resources;

use App\Filament\Forms\Components\Hidden;
use App\Helpers\FilamentComponentHelper;
use App\Helpers\TenancyHelper;
use App\Models\Resources\ResPartner;
use App\Models\Resources\ResPartnerCategory;
use Modules\Inventory\Filament\Resources\ResPartnerVendorResource\Pages;
use Modules\Inventory\Filament\Resources\ResPartnerVendorResource\RelationManagers;
use Modules\Inventory\Models\InvUomCategory;
use Modules\Inventory\Models\ResPartnerVendor;
use App\Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ResPartnerVendorResource extends Resource
{
    protected static ?string $model = ResPartner::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?int $navigationSort = 12;
    protected static ?string $label = 'Vendor';

    protected static ?string $navigationLabel = 'Vendor';

    protected static ?string $navigationGroup = 'Configuration - Item';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Fieldset::make('Info')->schema([
                    ...FilamentComponentHelper::generateSelectJsonForms(field: 'partner_category', label: 'Vendor Category', model: TenancyHelper::addWhereCurrentCompany(ResPartnerCategory::class), model_label: 'name'),
                    Forms\Components\Toggle::make('is_company')->default(true),
                    Forms\Components\TextInput::make('code')
                        ->maxLength(255)->required(),
                    Forms\Components\TextInput::make('name')
                        ->maxLength(255)->required(),
                    Forms\Components\TextInput::make('title')
                        ->maxLength(255)->required(),
                    Forms\Components\Textarea::make('notes'),
                ]),
                Hidden::make('is_vendor')->default(true),
                Hidden::make('is_supplier')->default(true),
                Hidden::make('is_primary')->default(true),
                Forms\Components\Fieldset::make('Contact')->schema([
                    Forms\Components\TextInput::make('email'),
                    Forms\Components\TextInput::make('phone'),
                    Forms\Components\TextInput::make('mobile'),
                    Forms\Components\TextInput::make('website'),
                ]),
                ...FilamentComponentHelper::generateAdministrativeAddress(isRequired: false),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('partner_category_row.name')
                    ->searchable(condition: [">'name'"])
                    ->label('Vendor Category'),
                Tables\Columns\TextColumn::make('code')
                    ->searchable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\BooleanColumn::make('is_company')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('mobile')
                    ->searchable(),
                Tables\Columns\TextColumn::make('website')
                    ->searchable(),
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
                return $query->where('is_vendor', true);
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
            'index' => Pages\ListResPartnerVendors::route('/'),
            'create' => Pages\CreateResPartnerVendor::route('/create'),
            'edit' => Pages\EditResPartnerVendor::route('/{record}/edit'),
        ];
    }
}
