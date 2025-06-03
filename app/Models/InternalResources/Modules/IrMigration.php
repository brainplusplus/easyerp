<?php

namespace App\Models\InternalResources\Modules;

use App\Casts\JsonObject;
use App\Traits\FromCodeUuid;
use App\Traits\HasJsonColumns;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IrMigration extends Model
{
    use HasFactory, FromCodeUuid, HasJsonColumns;

    protected $table = 'ir_migrations';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
//    protected $fillable = [
//        'name',
//        'code',
//        'parent_id',
//        'parent_row',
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
