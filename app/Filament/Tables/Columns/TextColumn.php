<?php

namespace App\Filament\Tables\Columns;

use App\Traits\Filament\OverrideTableColumnLabel;
use Illuminate\Support\Str;

class TextColumn extends \Filament\Tables\Columns\TextColumn
{
    use OverrideTableColumnLabel;
}
