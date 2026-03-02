<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Macro the route() function to automatically include locale for routes that need it
        Route::macro('withLocale', function ($name, $parameters = [], $absolute = true) {
            $locale = request()->route('locale') ?? app()->getLocale();

            $localeRoutes = [
                'login', 'register', 'password.request', 'password.reset',
                'reminders.index', 'reminders.create', 'reminders.edit',
                'reminders.export.csv', 'reminders.export.ics',
                'reminders.share.store', 'reminders.share.destroy', 'reminders.share.show',
                'calendar', 'dashboard', 'profile.edit', 'profile.update', 'profile.destroy',
                'settings.test-email', 'verification.notice', 'verification.verify',
                'verification.send', 'password.confirm', 'password.update', 'logout',
            ];

            if (in_array($name, $localeRoutes) && !isset($parameters['locale'])) {
                $parameters['locale'] = $locale;
            }

            return route($name, $parameters, $absolute);
        });
    }
}
