<?php

namespace Modules\HumanResource\Models;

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
class HrEmployee extends Model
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
        'company_row' => JsonObject::class,
        'branch_row' => JsonObject::class,
        'location_row' => JsonObject::class,
        'department_row' => JsonObject::class,
        'job_row' => JsonObject::class,
        'manager_row' => JsonObject::class,
        'employment_type_row' => JsonObject::class,
        'grade_row' => JsonObject::class,
        'res_user_row' => JsonObject::class,
        'timezone_row' => JsonArray::class,
        'tag_ids' => JsonArray::class,
        'tag_rows' => JsonArray::class,
//        'rel_hr_tags' => 'array',
        'country_row' => JsonObject::class,
        'state_row' => JsonObject::class,
        'city_row' => JsonObject::class,
        'sub_district_row' => JsonObject::class,
        'village_row' => JsonObject::class,
        'language_row' => JsonObject::class,
        'religion_row' => JsonObject::class,
        'bank_row' => JsonObject::class,
        'birth_country_row' => JsonObject::class,
        'marital_status_row' => JsonObject::class,
        'health_insurance_provider_row' => JsonObject::class,
        'families' => JsonArray::class,
        'degree_row' => JsonObject::class,
        'nationality_country_row' => JsonObject::class,
        'salary_currency_row' => JsonObject::class,
        'salary_cost_center_row' => JsonObject::class,
        'skills' => JsonArray::class,
        'resumes' => JsonArray::class,
        'documents' => JsonArray::class,
        'departure_reason_row' => JsonObject::class,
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
