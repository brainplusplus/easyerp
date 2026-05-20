<?php

namespace Modules\Recruitment\Models;

use App\Traits\HasJsonColumns;
use App\Traits\HasTimestampsAndSoftDeletesAndUser;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $id
 */
class RecStageStatus extends Model
{
    use HasFactory, HasUuids, HasJsonColumns, HasTimestampsAndSoftDeletesAndUser;

    /**
     * @var array
     */
//    protected $fillable = [
//        'id',
//        'name',
//        'is_first',
//        'is_hired',
//        'sequence'
//    ];

    protected $guarded = []; // Semua atribut boleh diisi massal

    protected $casts = [
//        'department' => JsonObject::class,
    ];

    protected function casts(): array
    {
        return $this->casts;
    }





}
