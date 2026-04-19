<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;

class LogSuccessfulLogin
{
    public function handle(Login $event)
    {
        \Log::info('Listener for successful login reached!');

        activity('auth')
            ->performedOn($event->user)
            ->causedBy($event->user)
            ->log('User logged in: ' . $event->user->email);
    }
}
