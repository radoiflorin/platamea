<?php

use App\Http\Controllers\CalendarController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\ReminderShareController;
use App\Http\Controllers\TemplateController;
use App\Http\Controllers\PublicContactController;
use App\Http\Controllers\ReminderExportController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/ro');

Route::prefix('{locale}')
    ->whereIn('locale', config('app.supported_locales'))
    ->middleware(['setlocale'])
    ->group(function () {
        Route::view('/', 'public.home')->name('landing');
        Route::view('/features', 'public.features')->name('features');
        Route::view('/pricing', 'public.pricing')->name('pricing');
        Route::view('/how-it-works', 'public.how')->name('how-it-works');
        Route::view('/about', 'public.about')->name('about');
        Route::view('/faq', 'public.faq')->name('faq');
        Route::view('/contact', 'public.contact')->name('contact');
        Route::post('/contact', [PublicContactController::class, 'store'])
            ->middleware('throttle:contact')
            ->name('contact.submit');

        // Public share link
        Route::get('/share/{token}', [ReminderShareController::class, 'show'])->name('reminders.share.show');

        require __DIR__.'/auth.php';

        // App routes (authenticated)
        Route::middleware(['auth', 'verified'])
            ->prefix('app')
            ->group(function () {
                Route::get('/dashboard', DashboardController::class)->name('dashboard');

                Route::prefix('settings')->group(function () {
                    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
                    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
                    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
                    Route::post('/send-test-email', [ProfileController::class, 'sendTestEmail'])->name('settings.test-email');
                });

                Route::resource('reminders', ReminderController::class)->except(['show']);
                Route::post('reminders/{reminder}/complete', [ReminderController::class, 'complete'])->name('reminders.complete');
                Route::post('reminders/{reminder}/duplicate', [ReminderController::class, 'duplicate'])->name('reminders.duplicate');
                Route::post('reminders/{reminder}/reactivate', [ReminderController::class, 'reactivate'])->name('reminders.reactivate');
                Route::post('reminders/{reminder}/share', [ReminderShareController::class, 'store'])->name('reminders.share.store');
                Route::delete('reminders/{reminder}/share', [ReminderShareController::class, 'destroy'])->name('reminders.share.destroy');
                Route::resource('categories', CategoryController::class)->except(['show']);
                Route::resource('templates', TemplateController::class)->except(['show']);
                Route::get('/calendar', CalendarController::class)->name('calendar');
                Route::get('/reminders/export/ics', ReminderExportController::class)->name('reminders.export.ics');
                Route::get('/reminders/export/csv', [ReminderExportController::class, 'csv'])->name('reminders.export.csv');

                Route::middleware('can:admin')->group(function () {
                    Route::get('/admin', \App\Http\Controllers\AdminController::class)->name('admin.dashboard');
                    Route::post('admin/categories/{category}/toggle', [CategoryController::class, 'toggle'])->name('admin.categories.toggle');
                    Route::post('admin/templates/{template}/toggle', [TemplateController::class, 'toggle'])->name('admin.templates.toggle');
                });
            });
    });
