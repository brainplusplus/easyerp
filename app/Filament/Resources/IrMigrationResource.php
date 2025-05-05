<?php

namespace App\Filament\Resources;

use App\Filament\Resources\IrMigrationResource\Pages;
use App\Filament\Resources\IrMigrationResource\RelationManagers;
use App\Models\Resources\IrMigration;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class IrMigrationResource extends Resource
{
    protected static ?string $model = IrMigration::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('migration')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('batch')
                    ->required()
                    ->numeric(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('migration')
                    ->searchable(),
                Tables\Columns\TextColumn::make('batch')
                    ->numeric()
                    ->sortable(),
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
            'index' => Pages\ListIrMigrations::route('/'),
            'create' => Pages\CreateIrMigration::route('/create'),
            'view' => Pages\ViewIrMigration::route('/{record}'),
            'edit' => Pages\EditIrMigration::route('/{record}/edit'),
        ];
    }
}
