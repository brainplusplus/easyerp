<?php

namespace App\Filament\Forms\Components;
use App\Traits\Filament\OverrideFormComponentLabel;
use Filament\Forms\Components\Textarea as BaseTextarea;
use Illuminate\Support\Str;

class Textarea extends BaseTextarea
{
    use OverrideFormComponentLabel;
}
