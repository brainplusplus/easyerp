<?php

namespace App\Models\EzTypes;

use App\Helpers\EzTypeHelper;
use Illuminate\Database\Eloquent\Model;
use Sushi\Sushi;

class EzTypeWidget extends Model
{
    use Sushi;
    public $incrementing = false;
    protected $keyType = 'string';

    public function getRows()
    {
        return EzTypeHelper::getAllWidget();
    }

    public function model()
    {
        return $this->belongsTo(EzTypeModel::class, 'model_id');
    }
}
