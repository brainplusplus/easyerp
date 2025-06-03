<?php

namespace App\Models\Resources;

//use Laravel\Sanctum\PersonalAccessToken as SanctumPersonalAccessToken;
use Illuminate\Database\Eloquent\Model as SanctumPersonalAccessToken;

class ResPersonalAccessToken extends SanctumPersonalAccessToken
{
    protected $table = 'res_personal_access_tokens';

    protected $guarded = [];
}
