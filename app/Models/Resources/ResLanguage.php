<?php

namespace App\Models\Resources;

use App\Casts\JsonArray;
use App\Casts\JsonObject;
use App\Traits\FromCodeUuid;
use App\Traits\HasJsonColumns;
use App\Traits\TimestampsAndSoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResLanguage extends Model
{
    use HasFactory, FromCodeUuid, HasJsonColumns, TimestampsAndSoftDeletes;

    protected $table = 'res_languages';

//    protected $fillable = [
//        'code',
//        'name',
//        'keyword',
//        'locale_code',
//        'direction',
//        'date_format',
//        'time_format',
//        'week_start',
//        'grouping',
//        'decimal_point',
//        'thousands_sep',
//        'is_active',
//    ];

    protected $guarded = []; // Semua atribut boleh diisi massal


    protected $casts = [
        'grouping' => JsonArray::class,
    ];

    protected function casts(): array
    {
        return $this->casts;
    }
}
