<?php

namespace App\Models\Resources;

use App\Casts\JsonArray;
use App\Casts\JsonObject;
use App\Traits\HasJsonColumns;
use App\Traits\OrderedUuid;
use App\Traits\HasTimestampsAndSoftDeletesAndUser;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResCompany extends Model
{
    use HasFactory, OrderedUuid, HasJsonColumns, HasTimestampsAndSoftDeletesAndUser;

    protected $table = 'res_companies';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
//    protected $fillable = [
//        'abbreviation',
//        'name',
//        'country_id',
//        'country',
//        'currency_id',
//        'currency',
//        'is_group',
//        'parent_id',
//        'parent',
//        'tax_id',
//        'company_reg_id',
//        'logo',
//        'website',
//        'address_id',
//        'address',
//        'created_by',
//        'created_name',
//        'updated_by',
//        'updated_name',
//        'deleted_by',
//        'deleted_name',
//    ];

    protected $guarded = []; // Semua atribut boleh diisi massal

    protected $casts = [
        'country_row' => JsonObject::class,
        'currency_row' => JsonObject::class,
        'parent_row' => JsonObject::class,
        'add_fields' => JsonArray::class,
    ];

    protected function casts(): array
    {
        return $this->casts;
    }

}
