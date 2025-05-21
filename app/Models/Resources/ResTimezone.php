<?php

namespace App\Models\Resources;

use App\Traits\FromCodeUuid;
use App\Traits\HasJsonColumns;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResTimezone extends Model
{
    use HasFactory, FromCodeUuid, HasJsonColumns;

    protected $table = 'res_timezones';

//    protected $fillable = [
//        'code',
//        'name',
//        'gmt_offset',
//        'gmt_offset_name',
//        'abbreviation',
//        'currency_subunit_label',
//        'zone_name',
//    ];

    protected $guarded = []; // Semua atribut boleh diisi massal

    protected $casts = [
//        'grouping' => JsonArray::class,
    ];

    protected function casts(): array
    {
        return $this->casts;
    }

}
