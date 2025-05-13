<?php

namespace App\Filament\Forms\Components;

use App\Traits\Filament\OverrideFormComponentLabel;

class Wizard extends \Filament\Forms\Components\Wizard
{
    use OverrideFormComponentLabel;

    public static function getName(): string{
        return 'Wizard';
    }
}
