<?php

namespace Modules\HumanResource\Filament\Resources;

use App\Traits\Resources\GeneratesCleanModelLabel;
use Modules\HumanResource\Filament\Resources\HrTagResource\Pages;
use Modules\HumanResource\Filament\Resources\HrTagResource\RelationManagers;
use Modules\HumanResource\Models\HrTag;
use App\Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use App\Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class HrTagResource extends Resource
{
    use GeneratesCleanModelLabel;

    protected static ?string $model = HrTag::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?int $navigationSort = 1;
    protected static ?string $navigationLabel = 'Tags';

    protected static ?string $navigationGroup = 'Configuration - Personal Information';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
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
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListHrTags::route('/'),
            'create' => Pages\CreateHrTag::route('/create'),
            'view' => Pages\ViewHrTag::route('/{record}'),
            'edit' => Pages\EditHrTag::route('/{record}/edit'),
        ];
    }
}
