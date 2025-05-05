<?php

namespace App\Models\EzTypes;

use App\Helpers\EzTypeHelper;
use Illuminate\Database\Eloquent\Model;
use Sushi\Sushi;

class EzTypeMigration extends Model
{
    use Sushi;
    public $incrementing = false;
    protected $keyType = 'string';


    public function getRows()
    {
        return EzTypeHelper::getAllMigration();
    }

    public function model()
    {
        return $this->belongsTo(EzTypeModel::class, 'model_id');
    }
}
