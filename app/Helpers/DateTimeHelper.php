<?php

namespace App\Helpers;

use Carbon\Carbon;
use Filament\Tables\Table;

class DateTimeHelper
{
    public static function formatDate($date, $timezone = null, $format = null): string{
        $timezone = $timezone ?? config('app.timezone');
        $format ??= Table::$defaultDateDisplayFormat;
        return Carbon::parse($date, 'UTC')
            ->setTimezone($timezone )
            ->translatedFormat($format);
    }

    public static function formatDateTime($dateTime, $timezone = null, $format = null): string{
        $timezone = $timezone ?? config('app.timezone');
        $format ??= Table::$defaultDateTimeDisplayFormat;
        return Carbon::parse($dateTime, 'UTC')
            ->setTimezone($timezone )
            ->translatedFormat($format);
    }
}
