<?php

namespace App\Models\Resources;

use App\Casts\JsonArray;
use App\Casts\JsonObject;
use App\Traits\FromCodeUuid;
use App\Traits\HasJsonColumns;
use App\Traits\OrderedUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResModule extends Model
{
    use HasFactory, FromCodeUuid, HasJsonColumns;

    public $timestamps = true;

    protected $table = 'res_modules';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
//    protected $fillable = [
//        'name',
//        'code',
//        'parent_id',
//        'parent',
//    ];

    protected $guarded = [];

    protected $casts = [
        'parent_row' => JsonObject::class,
    ];

    protected function casts(): array
    {
        return $this->casts;
    }
}
