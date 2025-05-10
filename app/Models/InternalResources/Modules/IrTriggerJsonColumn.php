<?php

namespace App\Models\InternalResources\Modules;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IrTriggerJsonColumn extends Model
{
    //
    use HasFactory, HasUuids;

    protected $guarded = []; // Semua atribut boleh diisi massal

}
