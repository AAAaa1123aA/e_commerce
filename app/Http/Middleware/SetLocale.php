<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        $locale = $request->header('Accept-Language', config('app.locale'));
        if (str_contains($locale, ',')) {
            $locale = explode(',', $locale)[0];
        }

        $locale = substr($locale, 0, 2);

        app()->setLocale($locale);

        return $next($request);
    }
}
