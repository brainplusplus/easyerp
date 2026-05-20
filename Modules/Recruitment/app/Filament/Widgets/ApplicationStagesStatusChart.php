<?php

namespace Modules\Recruitment\Filament\Widgets;

use App\Helpers\ChartHelper;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;
use App\Helpers\I18N;
use Modules\Recruitment\Models\RecApplication;
use Modules\Recruitment\Models\RecStage;
use Modules\Recruitment\Models\RecStageStatus;

class ApplicationStagesStatusChart extends ApexChartWidget
{
    protected static ?string $chartId = 'ApplicantStageStatusesChart';

    protected static ?string $heading = 'Report Applicants Stage Statuses';

    protected static ?string $maxHeight = '500px';

//    protected static ?string $pollingInterval = '10s';
    protected static ?string $pollingInterval = null;

    protected static bool $isLazy = false;

    protected function getOptions(): array
    {
        //urutan union mempengaruhi
        $recStageQuery = RecStageStatus::query()
            ->select('name as stage_status_name', DB::raw('0 as total'), 'sequence');

        $applicantQuery = RecApplication::query()
            ->select(DB::raw("stage_status_row->>'name' as stage_status_name"), DB::raw('count(*) as total'), DB::raw('null as sequence'))
            ->groupBy('stage_status_name');

// Gunakan query builder untuk menyatukan
        $unionQuery = DB::table(DB::raw("({$recStageQuery->toSql()} UNION {$applicantQuery->toSql()}) as combined"))
            ->mergeBindings($recStageQuery->getQuery()) // penting agar binding dari subquery pertama masuk
            ->mergeBindings($applicantQuery->getQuery()) // binding dari subquery kedua
            ->orderBy('sequence', 'asc');

// Lanjutkan dengan pluck
        $array = $unionQuery->pluck('total', 'stage_status_name')->toArray();
//        $array[I18N::trans('applicant/stage/chart','empty')] = $array[""];
//        unset($array[""]);
        $colors = ChartHelper::generateRandomColors(count($array));
        return [
            'chart' => [
                'type' => 'pie',
                'width'=> "100%",
                'height' => 350,
            ],
//            'series' => [
//                [
//                    'name' => 'BlogPostsChart',
//                    'data' => [7, 4, 6, 10, 14, 7, 5, 9, 10, 15, 13, 18],
//                ],
//            ],
            'series' => array_values($array),
            'labels' => array_keys($array),
            'xaxis' => [
                'categories' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                'labels' => [
                    'style' => [
                        'fontFamily' => 'inherit',
                        'fontWeight' => 600,
                    ],
                ],
            ],
            'yaxis' => [
                'labels' => [
                    'style' => [
                        'fontFamily' => 'inherit',
                    ],
                ],
            ],
            'colors' => $colors,
            'responsive' => [
                [
                    'breakpoint' => 1000,
                    'options' => [
                        'plotOptions' => [
                            'bar' => [
                                'horizontal' => false,
                            ]
                        ],
                        'legend' => [
                            'position' => "bottom",
                        ]
                    ]
                ]
            ]
        ];
    }
}
