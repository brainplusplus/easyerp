<?php

namespace App\Observers;

use App\Models\Resources\ResUser;

class UserObserver
{
    public function updated(ResUser $user)
    {
        cache()->forget('user_' . $user->id);
    }

    public function deleted(ResUser $user)
    {
        cache()->forget('user_' . $user->id);
    }
}
