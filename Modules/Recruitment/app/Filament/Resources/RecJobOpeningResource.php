<?php

namespace Modules\Recruitment\Filament\Resources;

use App\Helpers\FilamentComponentHelper;
use App\Helpers\TenancyHelper;
use App\Models\ContractType;
use App\Models\JobCategory;
use App\Models\Location;
use App\Models\Question;
use App\Models\Requirement;
use App\Models\Resources\ResCompany;
use App\Models\Resources\ResLocation;
use App\Models\Skill;
use App\Models\Tag;
use App\Models\WorkingType;
use App\Traits\Resources\GeneratesCleanModelLabel;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Illuminate\Support\Str;
use Modules\HumanResource\Models\HrEmploymentType;
use Modules\HumanResource\Models\HrJob;
use Modules\HumanResource\Models\HrTag;
use Modules\HumanResource\Models\HrWorkingType;
use Modules\Recruitment\Filament\Resources\RecJobOpeningResource\Pages;
use Modules\Recruitment\Filament\Resources\RecJobOpeningResource\RelationManagers;
use Modules\Recruitment\Models\RecJobOpening;
use App\Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use App\Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Modules\Recruitment\Models\RecRequirement;
use Pelmered\FilamentMoneyField\Forms\Components\MoneyInput;

class RecJobOpeningResource extends Resource
{
    use GeneratesCleanModelLabel;

    protected static ?string $model = RecJobOpening::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Job Applications';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state) {
                        if (($get('slug') ?? '') !== Str::slug($old)) {
                            return;
                        }
                        $set('slug', Str::slug($state));
                    })
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('slug')
                    ->readonly()
                    ->maxLength(255),
                Forms\Components\RichEditor::make('description')
                    ->columnSpanFull(),
                Forms\Components\Fieldset::make()
                    ->label('Range Salary Section')
                    ->schema([
                        Forms\Components\Toggle::make('is_show_salary')
                            ->label('Is Show Range Salary')
                            ->default(true)
                            ->reactive(),
                        Forms\Components\TextInput::make('min_salary')
                            ->required()
                            ->currencyMask(thousandSeparator: '.', decimalSeparator: ',', precision: 0)
                            ->default(0),
                        Forms\Components\TextInput::make('max_salary')
                            ->required()
                            ->currencyMask(thousandSeparator: '.', decimalSeparator: ',', precision: 0)
                            ->default(0),
                    ])->columns(3),
                Forms\Components\Select::make('salary_period')
                    ->required()
                    ->options([
                        'hourly' => 'Hourly',
                        'daily' => 'Daily',
                        'monthly' => 'Monthly',
                        'yearly' => 'Yearly',
                        'fixed' => 'Fixed',
                    ])
                    ->default('monthly')
                    ->selectablePlaceholder(false),
                Forms\Components\TextInput::make('total_position')
                    ->required()
                    ->numeric()
                    ->default(1),
                Forms\Components\TextInput::make('min_experience')
                    ->required()
                    ->numeric()
                    ->default(0),
                Forms\Components\TextInput::make('max_experience')
                    ->required()
                    ->numeric()
                    ->default(0),
                ...FilamentComponentHelper::generateSelectJsonForms(field: 'job', label: 'Job', model: TenancyHelper::addWhereCurrentCompany(HrJob::class), model_label: 'name'),
                ...FilamentComponentHelper::generateSelectJsonForms(field: 'location', label: 'Location', model: TenancyHelper::addWhereCurrentCompany(ResLocation::class), model_label: 'name'),
                ...FilamentComponentHelper::generateSelectJsonForms(field: 'employment_type', label: 'Employment Type', model: TenancyHelper::addWhereCurrentCompany(HrEmploymentType::class), model_label: 'name'),
                ...FilamentComponentHelper::generateSelectJsonForms(field: 'working_type', label: 'Working Type', model: TenancyHelper::addWhereCurrentCompany(HrWorkingType::class), model_label: 'name'),
                Forms\Components\Group::make()
                    ->label('Requirements Section')
                    ->schema([
                        Forms\Components\Toggle::make('has_requirements')
                            ->label('Has Requirements')
                            ->default(false)
                            ->reactive(),
                        Forms\Components\CheckboxList::make('requirement_ids')
                            ->label('Requirements')
                            ->options(RecRequirement::all()->pluck('description', 'id'))
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                $requirements = RecRequirement::whereIn('id', $state)->get();
                                if ($requirements) {
                                    $set('requirement_rows', $requirements->map(function ($requirement) {
                                        return [
                                            'id' => $requirement->id,
                                            'name' => $requirement->name,
                                            'description' => $requirement->description,
                                            'is_required' => $requirement->is_required,
                                        ];
                                    }));
                                } else {
                                    $set('requirement_rows', []);
                                }
                            })
//                                ->rules(['required','array','min:'.Requirement::count()])
//                                ->required(true)
//                                ->validationMessages(['required' => 'Wajib di isi', 'array' => 'Wajib disimpan sebagai array', 'min' => 'Wajib disimpan sebagai semua requirement'])
                            ->hidden(fn(callable $get) => !$get('has_requirements')),
                        Forms\Components\Hidden::make('requirement_rows'),
                        Forms\Components\Repeater::make('other_requirements')
                            ->label('Other Requirements')
                            ->schema([
                                Forms\Components\Textarea::make('description'),
                                Forms\Components\Toggle::make('is_required')->default(false),
                            ])
                    ]),
                Forms\Components\CheckboxList::make('tag_ids')
                    ->label('Tags')
                    ->options(HrTag::all()->pluck('name', 'id'))
                    ->reactive()
                    ->afterStateUpdated(function ($state, callable $set) {
                        $tags = HrTag::whereIn('id', $state)->get();
                        if ($tags) {
                            $set('tag_rows', $tags->map(function ($tag) {
                                return [
                                    'id' => $tag->id,
                                    'name' => $tag->name,
                                ];
                            })->toArray());
                        } else {
                            $set('tag_rows', '[]');
                        }
                    }),
                Forms\Components\Hidden::make('tag_rows'),
                Forms\Components\Fieldset::make()
                    ->label('Activation')
                    ->schema([
                        Forms\Components\Toggle::make('is_using_date')
                            ->label('Is Using Date Period of Job Posting')
                            ->default(true)
                            ->reactive(),
                        Forms\Components\DateTimePicker::make('start_date')
                            ->required(fn($get) => $get('is_using_date'))  // Hanya wajib diisi jika is_using_date aktif
//                            ->rule(fn($get) => $get('is_using_date') ? 'before_or_equal:end_date' : '')  // Validasi jika is_using_date aktif
//                            ->rules(fn($get) => $get('is_using_date') ? ['before_or_equal:end_date'] : [])
//                            ->helperText('Start date must be before or equal to end date'),
                            ,
                        Forms\Components\DateTimePicker::make('end_date')
                            ->required(fn($get) => $get('is_using_date'))  // Sama seperti start_date
                            ->after('start_date')
                            ->helperText('Start date must be before or equal to end date'),

                Forms\Components\Toggle::make('is_active'),
                    ])
                    ->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('slug')
                    ->searchable(),
                Tables\Columns\TextColumn::make('start_date')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('end_date')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('salary_period'),
                Tables\Columns\TextColumn::make('job_row.name')
                    ->label('Job')
//                    ->searchable()
                ,
                Tables\Columns\TextColumn::make('location_row.name')
                    ->label('Location')
//                    ->searchable()
                ,
                Tables\Columns\TextColumn::make('employment_type_row.name')
                    ->label('Employment Type')
//                    ->searchable()
                ,
                Tables\Columns\TextColumn::make('working_type_row.name')
                    ->label('Working Type')
//                    ->searchable(),
                ,
                Tables\Columns\TextColumn::make('min_salary')
                    ->currency("IDR", true),
                Tables\Columns\TextColumn::make('max_salary')
                    ->currency("IDR", true),
                Tables\Columns\TextColumn::make('status'),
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
            'index' => Pages\ListRecJobOpenings::route('/'),
            'create' => Pages\CreateRecJobOpening::route('/create'),
            'edit' => Pages\EditRecJobOpening::route('/{record}/edit'),
        ];
    }
}
