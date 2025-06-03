<?php

namespace App\Models\InternalResources\Modules;

use App\Traits\HasJsonColumns;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use OwenIt\Auditing\Models\Audit;

class IrAudit extends Audit
{
    use HasFactory, HasUuids, HasJsonColumns;

    public $timestamps = true;

    protected $guarded = [];
}
