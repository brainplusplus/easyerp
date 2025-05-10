<?php

namespace App\Models\Resources;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Testing\Fluent\Concerns\Has;

class ResLocation extends Model
{
    //
    use HasFactory, HasUuids;

    protected $guarded = []; // Semua atribut boleh diisi massal

}
