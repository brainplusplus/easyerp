<?php

namespace App\Filament\Resources;

use App\Filament\Resources\IrTriggerJsonColumnResource\Pages;
use App\Models\InternalResources\Modules\IrTriggerJsonColumn;
use App\Filament\Forms;
use App\Traits\Resources\GeneratesCleanModelLabel;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use App\Filament\Tables;
use Filament\Tables\Table;

class IrTriggerJsonColumnResource extends Resource
{
    use GeneratesCleanModelLabel;

    protected static ?string $model = IrTriggerJsonColumn::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Configuration - Others';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('is_active')->required(),
Forms\Components\TextInput::make('source_field_id')->required(),
Forms\Components\TextInput::make('destination_table')->required(),
Forms\Components\TextInput::make('destination_field_id')->required(),
Forms\Components\TextInput::make('destination_field_target')->required(),
Forms\Components\TextInput::make('destination_field_type')->required(),
Forms\Components\TextInput::make('source_table')->required()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('is_active')->sortable()->searchable(),
Tables\Columns\TextColumn::make('source_field_id')->sortable()->searchable(),
Tables\Columns\TextColumn::make('destination_table')->sortable()->searchable(),
Tables\Columns\TextColumn::make('destination_field_id')->sortable()->searchable(),
Tables\Columns\TextColumn::make('destination_field_target')->sortable()->searchable(),
Tables\Columns\TextColumn::make('destination_field_type')->sortable()->searchable(),
Tables\Columns\TextColumn::make('source_table')->sortable()->searchable()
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
            'index' => Pages\ListIrTriggerJsonColumns::route('/'),
            'create' => Pages\CreateIrTriggerJsonColumn::route('/create'),
            'view' => Pages\ViewIrTriggerJsonColumn::route('/{record}'),
            'edit' => Pages\EditIrTriggerJsonColumn::route('/{record}/edit'),
        ];
    }
}
