<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Console\Scheduling\Schedule;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'setlocale' => \App\Http\Middleware\SetLocale::class,
        ]);

        $middleware->append(\App\Http\Middleware\HandleLocaleInRedirects::class);
    })
    ->withSchedule(function (Schedule $schedule): void {
        $time = env('REMINDER_SEND_TIME', '08:00');
        $schedule->command('reminders:send-due')->dailyAt($time);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Illuminate\Routing\Exceptions\UrlGenerationException $e, \Illuminate\Http\Request $request) {
            // If the error is about missing locale parameter, try to add it
            if (str_contains($e->getMessage(), 'Missing parameter: locale')) {
                $locale = $request->route('locale') ?? app()->getLocale();

                // Try to extract the route name from the error message
                if (preg_match('/\[Route: (\w+(?:\.\w+)*)\]/', $e->getMessage(), $matches)) {
                    $routeName = $matches[1];
                    try {
                        $url = route($routeName, ['locale' => $locale]);
                        return redirect($url);
                    } catch (\Exception $ignored) {
                        // If this also fails, let the original exception be thrown
                    }
                }
            }
        });
    })->create();
