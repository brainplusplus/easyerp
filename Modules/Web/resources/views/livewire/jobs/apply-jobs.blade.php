<div>
    @if(
               $job_opening->is_active &&
               (
                   ($job_opening->is_using_date && Carbon\Carbon::now() > $job_opening->start_date && \Carbon\Carbon::now() < $job_opening->end_date)
                   || !$job_opening->is_using_date
               )
       )
        <div>
            <div class="mx-auto p-6 bg-white shadow-md rounded-lg">
                <h1 class="text-3xl font-bold mb-4">{{ $job_opening->title }}</h1>
            </div>
{{--            <form wire:submit="create">--}}
            <form x-data  enctype="multipart/form-data" wire:submit.prevent="
              beforeCreate().then(() => {
                   $wire.create().then(() => {
                          isUploading = false;
                      });
              });
          ">
                {{ $this->form }}

                {{--            <button type="submit">--}}
                {{--                Submit--}}
                {{--            </button>--}}
            </form>

            <x-filament-actions::modals/>
            <div class="mt-6">
                <div class="inline-flex rounded-md shadow-sm">
                    <a href="{{ route('jobs.index') }}"
                       class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800  mr-2">
                        Kembali Ke Halaman Depan
                    </a>
                    <a href="{{ route('jobs.show', ['id' => $this->job_opening->id]) }}"
                       class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                        Kembali ke Detail Pekerjaan
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="mx-auto p-6 bg-white shadow-md rounded-lg">
            <h3 class="text-xl font-bold mb-4">{{ $job_opening->title }} Sudah tidak Aktif/Berakhir</h3>
            <div class="mt-6">
                <div class="inline-flex rounded-md shadow-sm">
                    <a href="{{ route('jobs.index') }}"
                       class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800  mr-2">
                        Kembali Ke Halaman Depan
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>

@push('scripts')
    <script>
        // Your JS here.
        function handleSubmit() {

            Livewire.dispatch('beforeCreate');

            setTimeout(() => {
                Livewire.all()[0].$wire.create();
                // this.$refs.formEl.submit();
            }, 500);
        }
    </script>
@endpush

