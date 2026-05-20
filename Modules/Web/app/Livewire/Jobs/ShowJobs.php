<?php

namespace Modules\Web\Livewire\Jobs;

use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use App\Filament\Tables;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Modules\Recruitment\Models\RecJobOpening;

class ShowJobs extends Component
{

    public RecJobOpening $job_opening;

    public function mount($id)
    {
        $job_opening = RecJobOpening::find($id);
        if (!$job_opening) {
            $this->flash('error', 'Gagal !', [
                'position' => 'center',
                'timer' => null,
                'toast' => false,
                'text' => 'Tidak ditemukan job/pekerjaan',
                'showCancelButton' => false,
                'showConfirmButton' => true,
                'onConfirmed' => 'confirmed',
                'confirmButtonText' => 'OK'
            ], '/');
            return;
        }
        $this->job_opening = $job_opening;
    }

    public function render()
    {
        return view('web::livewire.jobs.show-jobs')->layout('web::components.layouts.app');
    }
}
