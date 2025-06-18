<?php

namespace App\Models\Resources;

use App\Casts\JsonArray;
use App\Traits\FromCodeUuid;
use App\Traits\HasJsonColumns;
use App\Traits\HasTimestampsAndSoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResCurrency extends Model
{
    use HasFactory, FromCodeUuid, HasJsonColumns, HasTimestampsAndSoftDeletes;

    protected $table = 'res_currencies';

//    protected $fillable = [
//        'code',
//        'name',
//        'symbol',
//        'position',
//        'currency_unit_label',
//        'currency_subunit_label',
//        'number_format',
//        'decimal_point',
//        'thousands_sep',
//        'decimal_places',
//        'rounding',
//        'is_active',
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
