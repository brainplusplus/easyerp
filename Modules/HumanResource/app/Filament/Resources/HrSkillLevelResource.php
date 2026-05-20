<?php

namespace Modules\HumanResource\Filament\Resources;

use App\Helpers\FilamentComponentHelper;
use App\Helpers\TenancyHelper;
use App\Traits\Resources\GeneratesCleanModelLabel;
use Modules\HumanResource\Filament\Resources\HrSkillLevelResource\Pages;
use Modules\HumanResource\Filament\Resources\HrSkillLevelResource\RelationManagers;
use Modules\HumanResource\Models\HrSkillLevel;
use App\Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use App\Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Modules\HumanResource\Models\HrSkillType;

class HrSkillLevelResource extends Resource
{
    use GeneratesCleanModelLabel;

    protected static ?string $model = HrSkillLevel::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?int $navigationSort = 3;
    protected static ?string $navigationLabel = 'Skill Levels';

    protected static ?string $navigationGroup = 'Configuration - Skills';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                ...FilamentComponentHelper::generateSelectJsonForms(field: 'skill_type', label: 'Skill Type', model: TenancyHelper::addWhereCurrentCompany(HrSkillType::class), model_label: 'name'),
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('progress')
                    ->required()
                    ->default(50)
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100),
                Forms\Components\Toggle::make('is_default')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                FilamentComponentHelper::generateJsonColumnObject('skill_type_row', 'name', label: 'Skill Type'),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('progress')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_default')
                    ->boolean(),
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
            'index' => Pages\ListHrSkillLevels::route('/'),
            'create' => Pages\CreateHrSkillLevel::route('/create'),
            'view' => Pages\ViewHrSkillLevel::route('/{record}'),
            'edit' => Pages\EditHrSkillLevel::route('/{record}/edit'),
        ];
    }
}
