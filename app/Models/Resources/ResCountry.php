<?php

namespace App\Models\Resources;

use App\Casts\JsonArray;
use App\Casts\JsonObject;
use App\Traits\FromCodeUuid;
use App\Traits\HasJsonColumns;
use App\Traits\HasTimestampsAndSoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResCountry extends Model
{
    use HasFactory, FromCodeUuid, HasJsonColumns, HasTimestampsAndSoftDeletes;

    protected $table = 'res_countries';

//    protected $fillable = [
//        'code',
//        'name',
//        'name_position',
//        'phone_code',
//        'vat_label',
//        'address_format',
//        'state_required',
//        'zip_required',
//        'currency_id',
//        'currency',
//        'numeric_code',
//        'capital',
//        'tld',
//        'region',
//        'subregion',
//        'nationality',
//        'date_format',
//        'time_format',
//        'date_format_excel',
//        'time_format_excel',
//        'timezone_ids',
//        'timezones',
//    ];

    protected $guarded = []; // Semua atribut boleh diisi massal


    protected $casts = [
        'currency_row' => JsonObject::class,
        'timezone_rows' => JsonArray::class,
    ];

    protected function casts(): array
    {
        return $this->casts;
    }
}
