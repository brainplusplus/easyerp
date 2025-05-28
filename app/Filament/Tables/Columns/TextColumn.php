<?php

namespace App\Filament\Tables\Columns;

use App\Helpers\DateTimeHelper;
use App\Traits\Filament\OverrideTableColumnLabel;
use Illuminate\Support\Str;
use Filament\Tables\Table;
use Carbon\Carbon;
class TextColumn extends \Filament\Tables\Columns\TextColumn
{
    use OverrideTableColumnLabel;
    public function dateTime(\Closure|string|null $format = null, ?string $timezone = null): static
    {
        $this->isDateTime = true;

        $format ??= Table::$defaultDateTimeDisplayFormat;

        $timezone = $timezone ?? env('DEFAULT_TIMEZONE','Asia/Jakarta');

//        dd($format);
//        $format = "LLLL";
        $this->date($format, $timezone);

        return $this;
    }

    public function date(\Closure|string|null  $format = null, ?string $timezone = null): static
    {
        $this->isDate = true;

        $format ??= Table::$defaultDateDisplayFormat;

        $this->formatStateUsing(static function (\Filament\Tables\Columns\TextColumn $column, $state) use ($format, $timezone): ?string {
            if (blank($state)) {
                return null;
            }

            $formatState = DateTimeHelper::formatDate($state, $format, $timezone ?? $column->getTimezone());
            return $formatState;
        });

        return $this;
    }
}
