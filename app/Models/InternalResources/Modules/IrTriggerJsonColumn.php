<?php

namespace App\Models\InternalResources\Modules;

use App\Traits\HasJsonColumns;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IrTriggerJsonColumn extends Model
{
    //
    use HasFactory, HasUuids, HasJsonColumns;

    public $timestamps = true;

    protected $guarded = []; // Semua atribut boleh diisi massal

}
