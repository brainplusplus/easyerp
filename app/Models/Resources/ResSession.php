<?php

namespace App\Models\Resources;

use Illuminate\Database\Eloquent\Model;

/**
 * @property integer $id
 * @property string $module
 * @property string $name
 * @property string $comment
 * @property boolean $timestamps
 * @property boolean $soft_deletes
 * @property boolean $migrated
 * @property boolean $generated
 * @property string $created_at
 * @property string $updated_at
 */
class ResSession extends Model
{
    protected $table = 'res_sessions';
    /**
     * @var array
     */
    protected $fillable = ['user_id', 'ip_address', 'user_agent', 'payload'];
}
