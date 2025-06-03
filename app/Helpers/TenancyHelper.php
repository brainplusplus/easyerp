<?php

namespace App\Helpers;

use App\Models\Resources\ResCompany;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class TenancyHelper
{
//    public static function getCurrentCompany()
//    {
//        $tenancyKey = "default";
//        return Cache::remember('company:'.$tenancyKey,   now()->addMinutes(30), function () {
//            try{
//                return ResCompany::query()->first();
//            }catch (\Throwable $e) {
//                return false;
//            }
//        });
//    }

    public static function getCurrentCompany()
    {
        $tenancyKey = "default";
        $cacheKey = 'company:' . $tenancyKey;

        $cached = Cache::get($cacheKey);

        if ($cached !== null) {
            return $cached;
        }

        try {
            $company = ResCompany::query()->first();

            if ($company) {
                Cache::put($cacheKey, $company, now()->addMinutes(30));
            }

            return $company;
        } catch (\Throwable $e) {
            // Tidak menyimpan hasil gagal ke cache
            return null;
        }
    }

    public static function addWhereCurrentCompany($query, $column = 'company_id'){
        if($query instanceof \Illuminate\Database\Eloquent\Builder){
            return $query->where($column, self::getCurrentCompany()->id);
        }else {
            return $query::query()->where($column, self::getCurrentCompany()->id);
        }
    }

}
