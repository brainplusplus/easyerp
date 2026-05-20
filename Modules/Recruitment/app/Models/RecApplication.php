<?php

namespace Modules\Recruitment\Models;

use App\Casts\JsonArray;
use App\Casts\JsonObject;
use App\Models\InternalResources\Modules\IrDocument;
use App\Models\InternalResources\Modules\IrHistory;
use App\Traits\HasJsonColumns;
use App\Traits\HasTimestampsAndSoftDeletesAndUser;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Modules\Email\Models\EmailMessage;

/**
 * @property string $id
* @property string $name
 */
class RecApplication extends Model
{
    use HasFactory, HasUuids, HasJsonColumns, HasTimestampsAndSoftDeletesAndUser;

    /**
     * @var array
     */
//    protected $fillable = [
//        'id',
//        'name'
//    ];


    protected $guarded = []; // Semua atribut boleh diisi massal

    protected $casts = [
        'job_opening_row' => JsonObject::class,
        'marital_status_row' => JsonObject::class,
        'current_country_row' => JsonObject::class,
        'current_state_row' => JsonObject::class,
        'current_city_row' => JsonObject::class,
        'current_sub_district_row' => JsonObject::class,
        'current_village_row' => JsonObject::class,
        'permanent_country_row' => JsonObject::class,
        'permanent_state_row' => JsonObject::class,
        'permanent_city_row' => JsonObject::class,
        'permanent_sub_district_row' => JsonObject::class,
        'permanent_village_row' => JsonObject::class,
        'stage_row' => JsonObject::class,
        'stage_status_row' => JsonObject::class,
        'resumes' => JsonArray::class,
        'skills' => JsonArray::class,
        'documents' => JsonArray::class,
        'add_fields' => JsonArray::class,
    ];

    protected function casts(): array
    {
        return $this->casts;
    }

    public function documents(): MorphMany
    {
        return $this->morphMany(IrDocument::class, 'documentable');
    }

    public function histories(): MorphMany
    {
        return $this->morphMany(IrHistory::class, 'historyable');
    }

    public function emails(): MorphMany
    {
        return $this->morphMany(EmailMessage::class, 'messageable');
    }

}
