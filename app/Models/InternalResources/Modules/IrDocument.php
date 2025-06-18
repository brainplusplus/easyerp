<?php

namespace App\Models\InternalResources\Modules;

use App\Traits\HasJsonColumns;
use App\Traits\HasTimestampsAndSoftDeletesAndUser;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class IrDocument extends Model
{
    use HasFactory, HasUuids, HasJsonColumns, HasTimestampsAndSoftDeletesAndUser;

    protected $guarded = []; // Semua atribut boleh diisi massal

    public function documentable(): MorphTo
    {
        return $this->morphTo();
    }
}
