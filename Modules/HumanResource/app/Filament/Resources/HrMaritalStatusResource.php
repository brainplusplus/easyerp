<?php

namespace Modules\HumanResource\Filament\Resources;

use App\Helpers\FilamentComponentHelper;
use App\Traits\Resources\GeneratesCleanModelLabel;
use Modules\HumanResource\Filament\Resources\HrMaritalStatusResource\Pages;
use Modules\HumanResource\Filament\Resources\HrMaritalStatusResource\RelationManagers;
use Modules\HumanResource\Models\HrMaritalStatus;
use App\Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use App\Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class HrMaritalStatusResource extends Resource
{
    use GeneratesCleanModelLabel;

    protected static ?string $model = HrMaritalStatus::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?int $navigationSort = 4;
    protected static ?string $navigationLabel = 'Marital Statuses';

    protected static ?string $navigationGroup = 'Configuration - Personal Information';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                ...FilamentComponentHelper::generateCodeByName(),
                Forms\Components\Textarea::make('aliases'),
                Forms\Components\Textarea::make('description'),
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
                Tables\Columns\TextColumn::make('aliases')
                    ->searchable(),
                Tables\Columns\TextColumn::make('description')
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
            'index' => Pages\ListHrMaritalStatuses::route('/'),
            'create' => Pages\CreateHrMaritalStatus::route('/create'),
            'view' => Pages\ViewHrMaritalStatus::route('/{record}'),
            'edit' => Pages\EditHrMaritalStatus::route('/{record}/edit'),
        ];
    }
}
