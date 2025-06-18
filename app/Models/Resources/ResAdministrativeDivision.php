<?php

namespace App\Models\Resources;

use App\Casts\JsonArray;
use App\Casts\JsonObject;
use App\Traits\FromCodeUuid;
use App\Traits\HasJsonColumns;
use App\Traits\HasTimestampsAndSoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResAdministrativeDivision extends Model
{
    use HasFactory, FromCodeUuid, HasJsonColumns, HasTimestampsAndSoftDeletes;

    protected $table = 'res_administrative_divisions';

    protected $casts = [
//        'currency' => JsonObject::class,
//        'timezones' => JsonArray::class,
    ];

//    protected $fillable = [
//        'name',
//        'country_id',
//        'country_code',
//        'country_name',
//        'code',
//        'area_code',
//        'parent_id',
//        'parent_code',
//        'parent_area_code',
//        'parent_name',
//        'level',
//        'level_type',
//        'level_name',
//        'latitude',
//        'longitude',
//        'zip_code',
//    ];

    protected $guarded = [];

    protected function casts(): array
    {
        return $this->casts;
    }

}
