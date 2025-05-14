<?php

namespace App\Models\InternalResources\Modules;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Models\Audit;
use Spatie\LaravelSettings\Models\SettingsProperty;

class IrSetting extends SettingsProperty
{
    use HasFactory, HasUuids;

    protected $table = 'ir_settings';
}
