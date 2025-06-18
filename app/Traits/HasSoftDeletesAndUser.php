<?php
namespace App\Traits;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

trait HasSoftDeletesAndUser
{
    use SoftDeletes;

    public static function bootSoftDeletesAndUser()
    {
        static::deleting(function ($model) {
            // Pastikan ini bukan force delete
            if (! $model->isForceDeleting()) {
                if (Auth::check()) {
                    $user = Auth::user();
                    // Set field, biarkan Laravel menyimpannya saat SoftDeletes dijalankan
                    $model->deleted_by = $user->id;
                    $model->delete_name = "{$user->name} ({$user->email})";
                }
            }
        });

        static::restoring(function ($model) {
            $model->deleted_by = null;
            $model->delete_name = null;
        });
    }
}

