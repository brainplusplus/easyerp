<?php

namespace App\Helpers;

use Carbon\Carbon;
use Filament\Tables\Table;

class DateTimeHelper
{
    public static function formatDate($date,  $format = null, $timezone = null,): string{
        $timezone = $timezone ?? env('DEFAULT_TIMEZONE','Asia/Jakarta');
        $format ??= Table::$defaultDateDisplayFormat;
        return Carbon::parse($date, 'UTC')
            ->setTimezone($timezone )
            ->translatedFormat($format);
    }

    public static function formatDateTime($dateTime, $format = null, $timezone = null,): string{
        $timezone = $timezone ?? env('DEFAULT_TIMEZONE','Asia/Jakarta');
        $format ??= Table::$defaultDateTimeDisplayFormat;
        return Carbon::parse($dateTime, 'UTC')
            ->setTimezone($timezone )
            ->translatedFormat($format);
    }
}
