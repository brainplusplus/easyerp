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
            $job_opening->is_active &&
            (
                ($job_opening->is_using_date && Carbon\Carbon::now() > $job_opening->start_date && \Carbon\Carbon::now() < $job_opening->end_date)
                || !$job_opening->is_using_date
            )
        )
        <div class="mx-auto p-6 bg-white shadow-md rounded-lg">
            <h1 class="text-3xl font-bold mb-4">{{ $job_opening->title }}</h1>
            <h3 class="text-xl font-bold mb-4">
                {!! html_entity_decode($job_opening->description)  !!}
            </h3>

            <div class="mb-4">
                <span class="text-gray-700 font-semibold">Kategori:</span>
                <span class="text-gray-600">{{ $job_opening->job_row['name'] ?? 'N/A' }}</span>
            </div>

            <div class="mb-4">
                <span class="text-gray-700 font-semibold">Lokasi:</span>
                <span class="text-gray-600">{{ $job_opening->location_row['name'] ?? 'N/A' }}</span>
            </div>

            <div class="mb-4">
                <span class="text-gray-700 font-semibold">Jenis Kontrak:</span>
                <span class="text-gray-600">{{ $job_opening->employment_type_row['name'] ?? 'N/A' }}</span>
            </div>

            <div class="mb-4">
                <span class="text-gray-700 font-semibold">Jenis Pekerjaan:</span>
                <span class="text-gray-600">{{ $job_opening->working_type_row['name'] ?? 'N/A' }}</span>
            </div>

            <div class="mb-4">
                <span class="text-gray-700 font-semibold">Pengalaman Kerja:</span>
                <span class="text-gray-600">

                @if($job_opening->min_experience == 0 && $job_opening->max_experience == 0)
                        Tidak disebutkan
                    @elseif($job_opening->min_experience > $job_opening->max_experience || ($job_opening->min_experience == $job_opening->max_experience && $job_opening->min_experience > 0))
                        {{ $job_opening->min_experience }} Tahun
                    @elseif($job_opening->min_experience < $job_opening->max_experience && $job_opening->min_experience == 0)
                        {{ $job_opening->max_experience }} Tahun
                    @else
                        {{ $job_opening->min_experience }} - {{ $job_opening->max_experience }} Tahun
                    @endif
            </span>
            </div>

            <div class="mb-4">
                <span class="text-gray-700 font-semibold">Gaji (Range/Spesifik):</span>
                @if ($job_opening->is_show_salary)
                    <span class="text-gray-600">
                    @if($job_opening->min_salary == 0 && $job_opening->max_salary == 0)
                            Tidak disebutkan
                        @elseif($job_opening->min_salary > $job_opening->max_salary || ($job_opening->min_salary == $job_opening->max_salary && $job_opening->min_salary > 0))
                            {{ formatRupiah($job_opening->min_salary) }} ( {{ $periods[$job_opening->salary_period] }} )
                        @elseif($job_opening->min_salary < $job_opening->max_salary && $job_opening->min_salary == 0)
                            {{ formatRupiah($job_opening->max_salary) }} ( {{ $periods[$job_opening->salary_period] }} )
                        @else
                            {{ formatRupiah($job_opening->min_salary) }} - {{ formatRupiah($job_opening->max_salary) }}
                            ( {{ $periods[$job_opening->salary_period] }} )
                        @endif
                </span>
                @else
                    <span class="text-gray-600">Tidak disebutkan</span>
                @endif
            </div>

            @if (count($job_opening->skill_rows) > 0)
                <div class="mb-4">
                    <span class="text-gray-700 font-semibold">Kemampuan/Skills :</span>
                    <ul class="list-disc list-inside text-gray-600">
                        @foreach ($job_opening->skill_rows as $skill)
                            <li>{{ $skill['name'] }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($job_opening->has_requirements)
                <div class="mb-4">
                    <span class="text-gray-700 font-semibold">Persyaratan :</span>
                    <ul class="list-disc list-inside text-gray-600">
                        @foreach ($job_opening->requirement_rows as $requirement)
                            <li>{{ $requirement['description'] }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (count($job_opening->tag_rows) > 0)
                <div class="mb-4">
                    <span class="text-gray-700 font-semibold">
                        @foreach ($job_opening->tag_rows as $tag)
                            #{{ $tag['name'] }}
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
                    <a href="{{ route('jobs.apply', ['id' => $job_opening->id]) }}"
                       class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                        Lamar Pekerjaan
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
