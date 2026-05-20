<?php

namespace Modules\Web\Livewire\Jobs;

use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use App\Filament\Tables;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Livewire\Component;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;
use Modules\Recruitment\Models\RecJobOpening;
use Jantinnerezo\LivewireAlert\Enums;

class ListJobs extends Component implements HasForms, HasTable
{
    use InteractsWithForms;
    use InteractsWithTable;


    public function table(Table $table): Table
    {
        return $table
            ->query(RecJobOpening::query())
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Posisi Pekerjaan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('total_position')
                    ->label('Jumlah Posisi Pekerjaan')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('salary_period')
                    ->formatStateUsing(function ($state) {
                        return match ($state) {
                            'hourly' => 'Per Jam',
                            'daily' => 'Harian',
                            'monthly' => 'Bulanan',
                            'yearly' => 'Tahunan',
                            'fixed' => 'Proyek',
                            default => 'Unknown',
                        };
                    })->label('Periode Gaji'),
                Tables\Columns\TextColumn::make('job_row.name')
                    ->label('Kategori Pekerjaan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('location_row.name')
                    ->label('Lokasi')
                    ->searchable(),
                Tables\Columns\TextColumn::make('employment_type_row.name')
                    ->label('Jenis Kontrak')
                    ->searchable(),
                Tables\Columns\TextColumn::make('working_type_row.name')
                    ->label('Jenis Pekerjaan')
                    ->searchable(),
                Tables\Columns\BooleanColumn::make('is_active'),
            ])
            ->modifyQueryUsing(function (Builder $query) {
                return $query->where('is_active', true)
                    ->where(function ($query) {
                        $query->where(function ($query) {
                            $query->where('is_using_date', true)
                                ->where('start_date', '<=', Carbon::now())
                                ->where('end_date', '>=', Carbon::now());
                        })->orWhere->where('is_using_date', false);
                    });
            })
            ->filters([
                //
            ])
            ->actions([
                //
                Tables\Actions\Action::make('view')
                    ->label('Lihat Detail Pekerjaan')
                    ->url(fn (RecJobOpening $record): string => route('jobs.show', $record))
                    ->icon('heroicon-o-eye')
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    //
                ]),
            ]);
    }

    public function mount(): void{
        if(false){
            LivewireAlert::title('Notification')->position('center')->success()->withCancelButton('Ok')
                ->withOptions([Enums\Option::Timer->value => null])

                ->show();
        }
        if (request()->has('message')) {
            $message = request()->query('message');
//            $this->dispatchBrowserEvent('show-sweetalert', ['message' => $message]);
            LivewireAlert::title('Notification')->text($message)->position('center')->success()->show();

        }
    }
    public function render(): View
    {

        return view('web::livewire.jobs.list-jobs')->layout('web::components.layouts.app');
    }
}
