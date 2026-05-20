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
* @property string $module_name
* @property string $model_name
* @property string $table_name
* @property string $model
* @property string $subject
* @property string $content
* @property string $email_from
* @property string $is_default_recipients
* @property string $email_to
* @property string $email_to_partners
* @property string $email_cc
* @property string $email_reply_to
 */
class EmailTemplate extends Model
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
