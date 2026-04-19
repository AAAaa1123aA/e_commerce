<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Registered;
use Spatie\Activitylog\Models\Activity;

class LogRegisteredUser
{
    public function handle(Registered $event)
    {
        activity('auth')
            ->performedOn($event->user)
            ->causedBy($event->user)
            ->log('New account registered: ' . $event->user->email);
    }
}
