<?php

namespace Modules\Email\Models;

use App\Casts\JsonArray;
use App\Casts\JsonObject;
use App\Traits\HasJsonColumns;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @property string $id
* @property string $subject
* @property string $parent_id
* @property string $email_from
* @property string $email_to
* @property string $email_recipient_ids
* @property string $email_recipient_type
* @property string $email_cc
* @property string $email_reply_to
* @property string $schedule_date
* @property string $body
* @property string $is_auto_delete
* @property string $is_notification
* @property string $message_type
* @property string $outgoing_server_id
* @property string $model_name
* @property string $table_name
* @property string $value_id
* @property string $message_id
* @property string $references
* @property string $incoming_server_id
* @property string $email_headers
* @property string $email_attachments
* @property string $failure_reason
* @property string $status
 */
class EmailMessage extends Model
{
    use HasFactory, HasUuids, HasJsonColumns;

    public $timestamps = true;


    protected $guarded = []; // Semua atribut boleh diisi massal

    protected $casts = [
        'email_to_partners' => JsonArray::class,
        'message_attachments' => JsonArray::class,
        'template_row' => JsonObject::class,
        'parent_row' => JsonObject::class,
        'outgoing_server_row' => JsonObject::class,
        'incoming_server_row' => JsonObject::class,
    ];

    public function messageable(): MorphTo
    {
        return $this->morphTo();
    }

}
