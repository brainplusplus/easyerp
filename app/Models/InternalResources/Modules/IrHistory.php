<?php

namespace App\Models\InternalResources\Modules;

use App\Casts\JsonArray;
use App\Traits\HasJsonColumns;
use App\Traits\HasTimestampsAndUser;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class IrHistory extends Model
{
    use HasFactory, HasUuids, HasJsonColumns, HasTimestampsAndUser;

    protected $guarded = []; // Semua atribut boleh diisi massal

    protected $casts = [
        'data' => JsonArray::class,
    ];

    protected function casts(): array
    {
        return $this->casts;
    }

    public function historyable(): MorphTo
    {
        return $this->morphTo();
    }
}
