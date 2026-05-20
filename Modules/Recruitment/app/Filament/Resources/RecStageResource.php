<?php

namespace Modules\Recruitment\Filament\Resources;

use App\Traits\Resources\GeneratesCleanModelLabel;
use Modules\Recruitment\Filament\Resources\RecStageResource\Pages;
use Modules\Recruitment\Filament\Resources\RecStageResource\RelationManagers;
use Modules\Recruitment\Models\RecStage;
use App\Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use App\Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class RecStageResource extends Resource
{
    use GeneratesCleanModelLabel;

    protected static ?string $model = RecStage::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?int $navigationSort = 1;
    protected static ?string $navigationLabel = 'Stages';

    protected static ?string $navigationGroup = 'Configuration - Job Openings';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Toggle::make('is_interview'),
                Forms\Components\Toggle::make('is_hired'),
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
                Tables\Columns\BooleanColumn::make('is_interview')
                    ->boolean(),
                Tables\Columns\BooleanColumn::make('is_hired')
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
            'index' => Pages\ListRecStages::route('/'),
            'create' => Pages\CreateRecStage::route('/create'),
            'view' => Pages\EditRecStage::route('/{record}'),
            'edit' => Pages\EditRecStage::route('/{record}/edit'),
        ];
    }
}
