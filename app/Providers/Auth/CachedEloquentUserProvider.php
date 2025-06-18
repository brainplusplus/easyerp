<?php

namespace App\Providers\Auth;

use Illuminate\Auth\EloquentUserProvider;

class CachedEloquentUserProvider extends EloquentUserProvider
{
    public function retrieveById($identifier)
    {
        return cache()->remember('user_' . $identifier, now()->addHours(2), function () use ($identifier) {
            return parent::retrieveById($identifier);
        });
    }
}
