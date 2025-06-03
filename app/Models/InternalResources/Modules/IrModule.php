<?php

namespace App\Models\InternalResources\Modules;

use App\Casts\JsonArray;
use App\Traits\FromFieldsForUuid;
use App\Traits\HasJsonColumns;
use App\Traits\OrderedUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IrModule extends Model
{
    use HasFactory, FromFieldsForUuid, HasJsonColumns;

    public $timestamps = true;

    protected $table = 'ir_modules';

    protected $fields_for_uuid = ['name'];

//    protected $fillable = [
//        'name',
//        'title',
//        'description',
//        'color',
//        'placeholder',
//        'icon',
//        'version',
//        'docs',
//        'github',
//        'is_active',
//        'providers',
//        'type',
//    ];

    protected $guarded = [];

    protected $casts = [
        'providers' => JsonArray::class,
    ];

    protected function casts(): array
    {
        return $this->casts;
    }
}
