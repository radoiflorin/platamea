<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $supported = config('app.supported_locales', ['ro', 'en']);
        $routeLocale = $request->route('locale');
        $userLocale = Auth::user()->locale ?? null;

        $locale = $routeLocale ?: $userLocale ?: config('app.locale');
        $locale = in_array($locale, $supported, true) ? $locale : config('app.locale');

        App::setLocale($locale);
        URL::defaults(['locale' => $locale]);

        return $next($request);
    }
}
