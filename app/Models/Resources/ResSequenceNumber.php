<?php

namespace App\Models\Resources;

use App\Casts\JsonArray;
use App\Casts\JsonObject;
use App\Traits\FromCodeUuid;
use App\Traits\HasJsonColumns;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResSequenceNumber extends Model
{
    use HasFactory, FromCodeUuid, HasJsonColumns;

    public $timestamps = true;

    protected $table = 'res_sequence_numbers';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
//    protected $fillable = [
//        'name',
//        'code',
//        'numbering_default',
//        'module_id',
//        'module',
//        'prefix',
//        'suffix',
//        'step_sequence',
//        'next_sequence',
//        'digit_size',
//    ];

    protected $guarded = [];

    protected $casts = [
        'module_row' => JsonObject::class,
        'group_rows' => JsonArray::class,
    ];

    protected function casts(): array
    {
        return $this->casts;
    }
}
