<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HrEmployeeResource\Pages;

use App\Models\HrEmployee;

use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;

class HrEmployeeResource extends Resource
{
    protected static ?string $model = HrEmployee::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Master Data HR';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
               ...HrEmployeeMethods::getPersonalInfoFormSchema(),
                ...HrEmployeeMethods::getHrEducationAndSkillsFormSchema()
            ]);
    }

    public static function form2(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Wizard::make([

                    Forms\Components\Wizard\Step::make('Personal Information')
                        ->schema([
                            Forms\Components\TextInput::make('name')->required(),
                            Forms\Components\TextInput::make('phone')->required(),
                            Forms\Components\TextInput::make('email')->required(),
                            Forms\Components\TextInput::make('age')->required(),
                            Forms\Components\DatePicker::make('birth_date')->required(),
                            // Add other fields for wizard data diri...
                        ]),

                    Forms\Components\Wizard\Step::make('Education and Skills')
                        ->schema([
                            Forms\Components\Repeater::make('educations')
                                ->schema([
                                    Forms\Components\TextInput::make('education')
                                        ->label('Education')
                                        ->required(),
                                ]),
                            Forms\Components\Repeater::make('skills')
                                ->schema([
                                    Forms\Components\TextInput::make('skill')
                                        ->label('Skill')
                                        ->required(),
                                ]),
                            Forms\Components\Repeater::make('trainings')
                                ->schema([
                                    Forms\Components\TextInput::make('training')
                                        ->label('Training')
                                        ->required(),
                                ]),
                        ]),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
//                Tables\Columns\TextColumn::make('id')
//                    ->label('ID')
//                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('age')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('marital_code')
                    ->searchable(),
            ])
            ->filters([
                //

                Tables\Filters\Filter::make('created_at')
                    ->form([
                        Forms\Components\Select::make('time_filter')
                            ->options([
                                'all' => 'Seluruhnya',
                                '1_year' => '1 Tahun Terakhir',
                                '6_months' => '6 Bulan Terakhir',
                                '3_months' => '3 Bulan Terakhir',
                                '1_month' => '1 Bulan Terakhir',
                                '1_week' => '1 Minggu Terakhir',
                                '1_day' => '1 Hari Terakhir',
                            ])
                            ->required()
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        if ($data['time_filter'] === '1_year') {
                            return $query->where('created_at', '>=', Carbon::now()->subYears(1));
                        } elseif ($data['time_filter'] === '6_months') {
                            return $query->where('created_at', '>=', Carbon::now()->subMonths(6));
                        } elseif ($data['time_filter'] === '3_months') {
                            return $query->where('created_at', '>=', Carbon::now()->subMonths(3));
                        } elseif ($data['time_filter'] === '1_month') {
                            return $query->where('created_at', '>=', Carbon::now()->subMonth());
                        } elseif ($data['time_filter'] === '1_week') {
                            return $query->where('created_at', '>=', Carbon::now()->subWeek());
                        } elseif ($data['time_filter'] === '1_day') {
                            return $query->where('created_at', '>=', Carbon::now()->subDay());
                        } else {
                            return $query;
                        }
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
//                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
//                    Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListHrEmployees::route('/'),
            'create' => Pages\CreateHrEmployee::route('/create'),
            'view' => Pages\ViewHrEmployee::route('/{record}'),
            'edit' => Pages\EditHrEmployee::route('/{record}/edit'),
        ];
    }
}
