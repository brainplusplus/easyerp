<?php

namespace Modules\HumanResource\Filament\Resources;

use App\Helpers\FilamentComponentHelper;
use App\Helpers\TenancyHelper;
use App\Traits\Resources\GeneratesCleanModelLabel;
use Modules\HumanResource\Filament\Resources\HrJobResource\Pages;
use Modules\HumanResource\Filament\Resources\HrJobResource\RelationManagers;
use Modules\HumanResource\Models\HrDepartment;
use Modules\HumanResource\Models\HrJob;
use App\Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use App\Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Modules\HumanResource\Models\HrSkillType;

class HrJobResource extends Resource
{
    use GeneratesCleanModelLabel;

    protected static ?string $model = HrJob::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?int $navigationSort = 2;
    protected static ?string $navigationLabel = 'Jobs';

    protected static ?string $navigationGroup = 'Employees & Departments';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                ...FilamentComponentHelper::generateSelectJsonForms(field: 'department', label: 'Department', model: TenancyHelper::addWhereCurrentCompany(HrDepartment::class), model_label: 'complete_name'),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                FilamentComponentHelper::generateJsonColumnObject(field:'department_row', property:  'complete_name', label: 'Department'),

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
            'index' => Pages\ListHrJobs::route('/'),
            'create' => Pages\CreateHrJob::route('/create'),
            'view' => Pages\ViewHrJob::route('/{record}'),
            'edit' => Pages\EditHrJob::route('/{record}/edit'),
        ];
    }
}
