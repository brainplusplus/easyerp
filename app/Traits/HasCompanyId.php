<?php

namespace App\Traits;

use App\Helpers\TenancyHelper;
use Illuminate\Database\Eloquent\Model;

trait HasCompanyId
{
    public function addCompanyId()
    {
        if(!isset($this->attributes['company_id'])) {
            $company = TenancyHelper::getCurrentCompany();
            $this->attributes['company_id'] = $company->id;
            $this->attributes['company_row'] = json_encode($company->toArrayJson());
        }
    }
    protected static function bootHasCompanyId(): void
    {
        static::saving(function (Model $model) {
            $model->addCompanyId();
        });
    }
}
