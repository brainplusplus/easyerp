<?php

namespace App\Models\Resources;

use App\Traits\HasJsonColumns;
use App\Traits\HasTimestampsAndSoftDeletesAndUser;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResBank extends Model
{
    use HasFactory, HasUuids, HasJsonColumns, HasTimestampsAndSoftDeletesAndUser;

    protected $guarded = []; // Semua atribut boleh diisi massal
}
