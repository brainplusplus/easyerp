<?php

namespace App\Models\Resources;

use App\Casts\JsonArray;
use App\Casts\JsonObject;
use App\Traits\HasJsonColumns;
use App\Traits\HasTimestampsAndSoftDeletesAndUser;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResPartnerCategory extends Model
{
    use HasFactory, HasUuids, HasJsonColumns, HasTimestampsAndSoftDeletesAndUser;

    protected $guarded = []; // Semua atribut boleh diisi massal
    protected $casts = [
        'company_row' => JsonObject::class,
        'add_fields' => JsonArray::class,
    ];

    protected function casts(): array
    {
        return $this->casts;
    }
}
