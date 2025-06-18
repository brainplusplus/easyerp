<?php

namespace App\Traits;

trait HasTimestampsAndSoftDeletesAndUser
{
    use HasTimestampsAndUser, HasSoftDeletesAndUser;
}
