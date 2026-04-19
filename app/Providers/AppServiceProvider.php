<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Event;
use App\Listeners\LogRegisteredUser;
use App\Listeners\LogSuccessfulLogin;

class AppServiceProvider extends ServiceProvider
{

    public function boot(): void
    {
        DB::listen(function ($query) {
            Log::info('SQL Query Executed:', [
                'sql' => $query->sql,
                'bindings' => $query->bindings,
                'time' => $query->time
            ]);
        });

        Event::listen(
            Registered::class,
            LogRegisteredUser::class,
        );


        Event::listen(
            Login::class,
            LogSuccessfulLogin::class,
        );
    }
}
