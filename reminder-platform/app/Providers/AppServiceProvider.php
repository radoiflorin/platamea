<?php

namespace App\Providers;

use App\Models\Reminder;
use App\Models\ReminderCategory;
use App\Models\ReminderTemplate;
use App\Policies\ReminderCategoryPolicy;
use App\Policies\ReminderPolicy;
use App\Policies\ReminderTemplatePolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Reminder::class, ReminderPolicy::class);
        Gate::policy(ReminderCategory::class, ReminderCategoryPolicy::class);
        Gate::policy(ReminderTemplate::class, ReminderTemplatePolicy::class);

        RateLimiter::for('contact', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        RateLimiter::for('auth', function (Request $request) {
            return Limit::perMinute(10)->by($request->ip());
        });

        Gate::define('admin', fn ($user) => (bool) $user?->is_admin);
    }
}
