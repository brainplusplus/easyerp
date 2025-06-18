<?php
namespace App\Traits;

use Illuminate\Support\Facades\Auth;

trait HasTimestampsAndUser
{
    // Otomatis aktifkan timestamps
    public $timestamps = true;

    public static function bootTimestampsAndUser()
    {
        static::creating(function ($model) {
            if (Auth::check()) {
                $user = Auth::user();
                $model->created_by = $user->id;
                $model->created_name = "{$user->name} ({$user->email})";

                // Karena `creating` dipanggil sebelum `updating`, isi juga updated_by
                $model->updated_by = $user->id;
                $model->updated_name = "{$user->name} ({$user->email})";
            }
        });

        static::updating(function ($model) {
            if (Auth::check()) {
                $user = Auth::user();
                $model->updated_by = $user->id;
                $model->updated_name = "{$user->name} ({$user->email})";
            }
        });
    }
}
