<?php

namespace App\Models\EzTypes;

use App\Helpers\EzTypeHelper;
use Illuminate\Database\Eloquent\Model;
use Sushi\Sushi;

class EzTypeForm extends Model
{
    use Sushi;

    protected $schema = [
        'id' => 'string',
        'type' => 'string',
        'module_name' => 'string',
        'model_id' => 'string',
        'model_name' => 'string',
        'name' => 'string'
    ];
    public $incrementing = false;
    protected $keyType = 'string';

    public function getRows()
    {
        return EzTypeHelper::getAllForm();
    }

    public function model()
    {
        return $this->belongsTo(EzTypeModel::class, 'model_id');
    }

    protected function newRelatedInstance($class)
    {
        return tap(new $class, function ($instance) use ($class) {
            if (!$instance->getConnectionName()) {
                $instance->setConnection($this->getConnectionResolver()->getDefaultConnection());
                parent::newRelatedInstance($class);
            }
        });
    }
}
