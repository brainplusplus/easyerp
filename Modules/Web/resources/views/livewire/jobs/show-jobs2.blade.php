@php
    $periods = [
         'hourly' => 'Per Jam',
         'daily' => 'Harian',
         'monthly' => 'Bulanan',
         'yearly' => 'Tahunan',
         'fixed' => 'Proyek',
    ];
    function formatRupiah($value)
    {
        return "Rp. ".number_format($value,0,',','.');
    }
@endphp
<div>

    @if(
            $job->is_active &&
            (
                ($job->is_using_date && Carbon\Carbon::now() > $job->start_date && \Carbon\Carbon::now() < $job->end_date)
                || !$job->is_using_date
            )
        )
        <div class="mx-auto p-6 bg-white shadow-md rounded-lg">
            <h1 class="text-3xl font-bold mb-4">{{ $job->title }}</h1>
            <h3 class="text-xl font-bold mb-4">
                {!! html_entity_decode($job->description)  !!}
            </h3>

            <div class="mb-4">
                <span class="text-gray-700 font-semibold">Kategori:</span>
                <span class="text-gray-600">{{ $job->job_row->name ?? 'N/A' }}</span>
            </div>

            <div class="mb-4">
                <span class="text-gray-700 font-semibold">Lokasi:</span>
                <span class="text-gray-600">{{ $job->location_row->name ?? 'N/A' }}</span>
            </div>

            <div class="mb-4">
                <span class="text-gray-700 font-semibold">Jenis Kontrak:</span>
                <span class="text-gray-600">{{ $job->employment_type_row->name ?? 'N/A' }}</span>
            </div>

            <div class="mb-4">
                <span class="text-gray-700 font-semibold">Jenis Pekerjaan:</span>
                <span class="text-gray-600">{{ $job->working_type_row->name ?? 'N/A' }}</span>
            </div>

            <div class="mb-4">
                <span class="text-gray-700 font-semibold">Pengalaman Kerja:</span>
                <span class="text-gray-600">

                @if($job->min_experience == 0 && $job->max_experience == 0)
                        Tidak disebutkan
                    @elseif($job->min_experience > $job->max_experience || ($job->min_experience == $job->max_experience && $job->min_experience > 0))
                        {{ $job->min_experience }} Tahun
                    @elseif($job->min_experience < $job->max_experience && $job->min_experience == 0)
                        {{ $job->max_experience }} Tahun
                    @else
                        {{ $job->min_experience }} - {{ $job->max_experience }} Tahun
                    @endif
            </span>
            </div>

            <div class="mb-4">
                <span class="text-gray-700 font-semibold">Gaji (Range/Spesifik):</span>
                @if ($job->is_show_salary)
                    <span class="text-gray-600">
                    @if($job->min_salary == 0 && $job->max_salary == 0)
                            Tidak disebutkan
                        @elseif($job->min_salary > $job->max_salary || ($job->min_salary == $job->max_salary && $job->min_salary > 0))
                            {{ formatRupiah($job->min_salary) }} ( {{ $periods[$job->salary_period] }} )
                        @elseif($job->min_salary < $job->max_salary && $job->min_salary == 0)
                            {{ formatRupiah($job->max_salary) }} ( {{ $periods[$job->salary_period] }} )
                        @else
                            {{ formatRupiah($job->min_salary) }} - {{ formatRupiah($job->max_salary) }}
                            ( {{ $periods[$job->salary_period] }} )
                        @endif
                </span>
                @else
                    <span class="text-gray-600">Tidak disebutkan</span>
                @endif
            </div>

            @if ($job->has_requirements)
                <div class="mb-4">
                    <span class="text-gray-700 font-semibold">Persyaratan :</span>
                    <ul class="list-disc list-inside text-gray-600">
                        @foreach ($job->requirement_rows as $requirement)
                            <li>{{ $requirement->description }}</li>
                        @endforeach
                        @foreach ($job->other_requirements as $requirement)
                            <li>{{ $requirement->description }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (count($job->tag_rows) > 0)
                <div class="mb-4">
                    <span class="text-gray-700 font-semibold">
                        @foreach ($job->tag_rows as $tag)
                            #{{ $tag->name }}
                        @endforeach
                    </span>
                </div>
            @endif

            <div class="mt-6">
                <div class="inline-flex rounded-md shadow-sm">
                    <a href="{{ route('jobs.index') }}"
                       class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800  mr-2">
                        Kembali Ke Halaman Depan
                    </a>
                    <a href="{{ route('jobs.apply', ['id' => $job->id]) }}"
                       class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                        Lamar Pekerjaan
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="mx-auto p-6 bg-white shadow-md rounded-lg">
            <h3 class="text-xl font-bold mb-4">{{ $job->title }} Sudah tidak Aktif/Berakhir</h3>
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
