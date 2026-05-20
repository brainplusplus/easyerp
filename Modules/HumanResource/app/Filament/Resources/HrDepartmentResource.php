<?php

namespace Modules\HumanResource\Filament\Resources;

use App\Helpers\FilamentComponentHelper;
use App\Helpers\TenancyHelper;
use App\Models\Resources\ResCompany;
use App\Traits\Resources\GeneratesCleanModelLabel;
use Modules\HumanResource\Filament\Resources\HrDepartmentResource\Pages;
use Modules\HumanResource\Filament\Resources\HrDepartmentResource\RelationManagers;
use Modules\HumanResource\Models\HrDepartment;
use App\Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use App\Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Modules\HumanResource\Models\HrSkillType;

class HrDepartmentResource extends Resource
{
    use GeneratesCleanModelLabel;

    protected static ?string $model = HrDepartment::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?int $navigationSort = 1;
    protected static ?string $navigationLabel = 'Departments';

    protected static ?string $navigationGroup = 'Employees & Departments';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Name')
                    ->required(),
                ...FilamentComponentHelper::generateSelectJsonForms(field: 'company', label: 'Company', model: TenancyHelper::addWhereCurrentCompany(ResCompany::class, 'id'), model_label: 'name', is_required: true),
                ...FilamentComponentHelper::generateSelectJsonForms(field: 'parent', label: 'Parent', model: TenancyHelper::addWhereCurrentCompany(self::$model), model_label: 'complete_name'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('parent_row.name')
                    ->label('Parent'),
                Tables\Columns\TextColumn::make('complete_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('company_row.name')
                    ->label('Company'),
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
            'index' => Pages\ListHrDepartments::route('/'),
            'create' => Pages\CreateHrDepartment::route('/create'),
            'view' => Pages\ViewHrDepartment::route('/{record}'),
            'edit' => Pages\EditHrDepartment::route('/{record}/edit'),
        ];
    }
}
