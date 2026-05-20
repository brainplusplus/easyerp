<?php

namespace Modules\Email\Models;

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
* @property string $server_type
* @property string $server_host
* @property string $server_port
* @property string $is_ssl
* @property string $server_configuration
* @property string $server_script
* @property string $priority
* @property string $is_keep_attachments
* @property string $is_keep_original
* @property string $create_new_record_in_table
* @property string $create_new_record_configuration
 */
class EmailIncomingServer extends Model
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
//        'add_fields' => JsonArray::class,
//        'departure_reason_row' => JsonObject::class,
    ];


    protected function casts(): array
    {
        return $this->casts;
    }



}
