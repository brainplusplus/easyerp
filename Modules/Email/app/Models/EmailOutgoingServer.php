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
* @property string $from_filter
* @property string $smtp_authentication
* @property string $smtp_encryption
* @property string $smtp_debug
* @property string $smtp_host
* @property string $smtp_port
* @property string $smtp_user
* @property string $smtp_pass
* @property string $smtp_ssl_certificate
* @property string $smtp_ssl_private_key
* @property string $sequence
 */
class EmailOutgoingServer extends Model
{
    use HasFactory, HasUuids, HasJsonColumns, HasTimestampsAndSoftDeletesAndUser;


    protected $guarded = []; // Semua atribut boleh diisi massal

    protected $casts = [
        'email_recipient_ids' => JsonArray::class,
        'email_attachments' => JsonArray::class,
        'references' => JsonArray::class,
        'parent_id' => JsonObject::class,
        'outgoing_server_row' => JsonObject::class,
        'incoming_server_row' => JsonObject::class,
    ];


    protected function casts(): array
    {
        return $this->casts;
    }






}
