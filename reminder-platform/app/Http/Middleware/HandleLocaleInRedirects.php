<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HandleLocaleInRedirects
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Get the current locale from the route or use the app locale
        $locale = $request->route('locale') ?? app()->getLocale();

        // Store it so we can use it in redirects
        request()->attributes->set('locale', $locale);

        $response = $next($request);

        // If it's a redirect, ensure locale is included in relative URLs
        if ($response->isRedirection()) {
            $location = $response->headers->get('location');

            // Only process relative URLs (starting with /)
            if ($location && strpos($location, 'http') !== 0 && $location[0] === '/') {
                // Check if this URL doesn't already have a locale prefix
                if (!preg_match('#^/(' . implode('|', config('app.supported_locales', [])) . ')/#', $location)) {
                    // Add locale prefix to the URL
                    $location = '/' . $locale . $location;
                    $response->headers->set('location', $location);
                }
            }
        }

        return $response;
    }
}
