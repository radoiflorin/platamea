<?php

namespace App\Helpers;

use Illuminate\Routing\UrlGenerator;

class RouteHelper
{
    /**
     * Generate a URL to a named route, ensuring locale is included if required.
     */
    public static function route($name, $parameters = [], $absolute = true)
    {
        // Get the current locale from request or use app locale
        $locale = request()->route('locale') ?? app()->getLocale();

        // List of routes that require locale
        $localeRequiredRoutes = [
            'login',
            'register',
            'password.request',
            'password.reset',
            'reminders.index',
            'reminders.create',
            'reminders.edit',
            'reminders.export.csv',
            'reminders.export.ics',
            'reminders.share.store',
            'reminders.share.destroy',
            'reminders.share.show',
            'calendar',
            'dashboard',
            'profile.edit',
            'profile.update',
            'profile.destroy',
            'settings.test-email',
            'verification.notice',
            'verification.verify',
            'verification.send',
            'password.confirm',
            'password.update',
            'logout',
        ];

        // If this route requires locale and it's not in parameters, add it
        if (in_array($name, $localeRequiredRoutes)) {
            if (!is_array($parameters)) {
                $parameters = [];
            }
            if (!isset($parameters['locale'])) {
                $parameters['locale'] = $locale;
            }
        }

        return route($name, $parameters, $absolute);
    }
}
