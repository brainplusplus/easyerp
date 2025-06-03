<?php

namespace App\Models\Resources;

use App\Traits\HasJsonColumns;
use App\Traits\TimestampsAndSoftDeletesAndUser;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Testing\Fluent\Concerns\Has;

class ResLocation extends Model
{
    //
    use HasFactory, HasUuids, HasJsonColumns, TimestampsAndSoftDeletesAndUser;

    protected $guarded = []; // Semua atribut boleh diisi massal

}
