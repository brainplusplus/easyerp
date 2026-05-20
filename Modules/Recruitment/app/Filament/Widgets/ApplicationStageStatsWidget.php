<?php

namespace Modules\Recruitment\Filament\Widgets;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Modules\Recruitment\Models\RecApplication;
use Modules\Recruitment\Models\RecStage;
use Modules\Recruitment\Models\RecStageStatus;

class ApplicationStageStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $total = RecApplication::query()->count();
        $stageFirst = RecStage::query()->orderBy('sequence', 'asc')->first();
        $stageStatusFirst = RecStageStatus::query()->orderBy('sequence', 'asc')->first();
        $total_unprocessed = RecApplication::query()
            ->where('stage_id',$stageFirst->id)
            ->where('stage_status_id',$stageStatusFirst->id)
            ->count();
        $total_processed = $total - $total_unprocessed;

        return [
            Stat::make('Total Application', $total),
            Stat::make('Total Unprocessed Stage Application', $total_unprocessed),
            Stat::make('Total Has Processed Stage Application', $total_processed),
        ];
    }
}

