<?php

namespace Modules\Recruitment\Filament\Pages;

use App\Filament\Forms\Components\Fieldset;
use App\Filament\Forms\Components\Select;
use App\Filament\Forms\Components\TextInput;
use App\Filament\Forms\Components\Toggle;
use App\Helpers\FilamentComponentHelper;
use App\Filament\Forms;
use App\Helpers\TenancyHelper;
use Filament\Forms\Form;
use Filament\Pages\SettingsPage;
use Illuminate\Support\Facades\Schema;
use Modules\Email\Models\EmailOutgoingServer;
use Modules\Email\Models\EmailTemplate;
use Modules\Recruitment\Settings\RecruitmentSetting;

class ManageRecruitment extends SettingsPage
{
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationGroup = 'Configuration - Others';

    protected static string $settings = RecruitmentSetting::class;

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Toggle::make('application_is_using_validation')
                    ->label("Enable Apply Jobs Validation"),
                Select::make('application_identifier_column')
                    ->label('Pilih Kolom')
                    ->searchable()
                    ->options(function () {
                        // Mengambil nama kolom dari tabel 'employees'
                        $columns = Schema::getColumnListing('rec_applications');

                        // Membuat opsi dari nama kolom
                        return collect($columns)->mapWithKeys(function ($column) {
                            return [$column => ucwords(str_replace('_', ' ', $column))];
                        })->toArray();
                    })->default('identity_no'),
                Fieldset::make('Waktu Validasi')->schema([
                    TextInput::make('application_identifier_time_value')
                        ->label("Waktu")
                        ->numeric()->default(3),
                    Select::make('application_identifier_time_unit')
                        ->label('Satuan Waktu')
                        ->searchable()
                        ->options([
                            'days' => 'Hari',
                            'weeks' => 'Minggu',
                            'months' => 'Bulan',
                            'years' => 'Tahun',
                        ])->default('months')
                ]),
                ...FilamentComponentHelper::generateSelectJsonForms(field: 'default_outgoing_server', label: 'Default Outgoing Server', model: TenancyHelper::addWhereCurrentCompany(EmailOutgoingServer::class), model_label: 'name'),
                ...FilamentComponentHelper::generateSelectJsonForms(field: 'default_email_template', label: 'Default Email Template', model: TenancyHelper::addWhereCurrentCompany(EmailTemplate::class), model_label: 'name'),
            ]);
    }
}
