<?php

namespace Modules\Recruitment\Models;

use App\Casts\JsonArray;
use App\Casts\JsonObject;
use App\Traits\HasJsonColumns;
use App\Traits\HasTimestampsAndSoftDeletesAndUser;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $id
* @property string $name
 */
class RecJobOpening extends Model
{
    use HasFactory, HasUuids, HasJsonColumns, HasTimestampsAndSoftDeletesAndUser;

    protected array $includeJsonSuffixs = ['_row','_rows'];

    public function getIncludeJsonSuffixs(): array
    {
        return $this->includeJsonSuffixs;
    }

    /**
     * @var array
     */
//    protected $fillable = [
//        'id',
//        'name'
//    ];

    protected $guarded = []; // Semua atribut boleh diisi massal


    protected $casts = [
        'job_row' => JsonObject::class,
        'location_row' => JsonObject::class,
        'employment_type_row' => JsonObject::class,
        'working_type_row' => JsonObject::class,
        'tag_ids' => JsonArray::class,
        'tag_rows' => JsonArray::class,
        'skill_rows' => JsonArray::class,
//        'skills' => JsonArray::class,
        'question_ids' => JsonArray::class,
        'question_rows' => JsonArray::class,
        'requirement_ids' => JsonArray::class,
        'requirement_rows' => JsonArray::class,
        'other_requirements' => JsonArray::class,
    ];

    protected function casts(): array
    {
        return $this->casts;
    }


}
