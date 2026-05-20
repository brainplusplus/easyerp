<?php

namespace Modules\Recruitment\Filament\Resources;

use App\Traits\Resources\GeneratesCleanModelLabel;
use Modules\Recruitment\Filament\Resources\RecStageStatusResource\Pages;
use Modules\Recruitment\Filament\Resources\RecStageStatusResource\RelationManagers;
use Modules\Recruitment\Models\RecStageStatus;
use App\Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use App\Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class RecStageStatusResource extends Resource
{
    use GeneratesCleanModelLabel;

    protected static ?string $model = RecStageStatus::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationLabel = 'Stage Statuses';

    protected static ?string $navigationGroup = 'Configuration - Job Openings';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Toggle::make('is_rejected'),
                Forms\Components\Toggle::make('is_need_reason'),
                Forms\Components\Toggle::make('is_accepted'),
                Forms\Components\TextInput::make('sequence')
                    ->numeric()
                    ->default(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\BooleanColumn::make('is_rejected')
                    ->boolean(),
                Tables\Columns\BooleanColumn::make('is_need_reason')
                    ->boolean(),
                Tables\Columns\BooleanColumn::make('is_accepted')
                    ->boolean(),
                Tables\Columns\TextColumn::make('sequence')
                    ->numeric()
                    ->sortable(),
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
            ])
            ->defaultSort('sequence');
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
            'index' => Pages\ListRecStageStatuses::route('/'),
            'create' => Pages\CreateRecStageStatus::route('/create'),
            'view' => Pages\ViewRecStageStatus::route('/{record}'),
            'edit' => Pages\EditRecStageStatus::route('/{record}/edit'),
        ];
    }
}
