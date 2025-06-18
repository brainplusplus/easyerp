<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ResBranchResource\Pages;
use App\Filament\Resources\ResBranchResource\RelationManagers;
use App\Helpers\FilamentComponentHelper;
use App\Helpers\TenancyHelper;
use App\Models\Resources\ResBranch;
use App\Models\Resources\ResCompany;
use App\Traits\Resources\GeneratesCleanModelLabel;
use App\Filament\Forms;
use Awcodes\TableRepeater\Components\TableRepeater;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use App\Filament\Tables;
use Filament\Tables\Table;

class ResBranchResource extends Resource
{
    use GeneratesCleanModelLabel;

    protected static ?string $model = ResBranch::class;

    protected static ?string $navigationGroup = 'Configuration - Company';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('code')->required(),
                Forms\Components\TextInput::make('name')->required(),
                ...FilamentComponentHelper::generateSelectJsonForms(field: 'company', label: 'Company', model: TenancyHelper::addWhereCurrentCompany(ResCompany::class, 'id'), model_label: 'name', is_required: true),
                ...FilamentComponentHelper::generateAdministrativeAddress(isRequired: false),
                \Icetalker\FilamentTableRepeater\Forms\Components\TableRepeater::make('add_fields')
                    ->label('Additional Fields')
                    ->schema([
                        Forms\Components\TextInput::make('key')
                            ->label('Key')
                            ->required(),

                        Forms\Components\TextInput::make('label')
                            ->label('Label')
                            ->required(),

                        Forms\Components\TextInput::make('value')
                            ->label('Value')
                            ->required(),
                    ])
                    ->columns(3)
                    ->addActionLabel('Tambah Field')
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')->sortable()->searchable(),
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
            'index' => Pages\ListResBranches::route('/'),
            'create' => Pages\CreateResBranch::route('/create'),
            'view' => Pages\ViewResBranch::route('/{record}'),
            'edit' => Pages\EditResBranch::route('/{record}/edit'),
        ];
    }
}
