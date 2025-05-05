<?php

namespace App\Models\EzTypes;

use App\Helpers\EzTypeHelper;
use Illuminate\Database\Eloquent\Model;
use Sushi\Sushi;

class EzTypeResource extends Model
{
    use Sushi;
    public $incrementing = false;
    protected $keyType = 'string';


    public function getRows()
    {
        return EzTypeHelper::getAllPage();
    }

    public function model()
    {
        return $this->belongsTo(EzTypeModel::class, 'model_id');
    }

    public function form()
    {
        return $this->belongsTo(EzTypeForm::class, 'form_id');
    }

    public function table()
    {
        return $this->belongsTo(EzTypeForm::class, 'table_id');
    }
}
