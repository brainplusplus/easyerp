<?php

namespace App\Models\Resources;

use App\Casts\JsonArray;
use App\Casts\JsonObject;
use App\Traits\HasJsonColumns;
use App\Traits\OrderedUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResAddress extends Model
{
    use HasFactory, OrderedUuid, HasJsonColumns;

    protected $table = 'res_addresses';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
//    protected $fillable = [
//        'address_title',
//        'address_type',
//        'country_id',
//        'country',
//        'state_id',
//        'state',
//        'city',
//        'sub_district',
//        'village',
//        'address_line1',
//        'address_line2',
//        'zip_code',
//        'email',
//        'phone',
//        'fax',
//        'is_primary_address',
//        'is_shipping_address',
//        'disable',
//    ];

    protected $guarded = [];

    protected $casts = [
//        'currency_row' => JsonObject::class,
//        'timezone_rows' => JsonArray::class,
    ];

    protected function casts(): array
    {
        return $this->casts;
    }

}
