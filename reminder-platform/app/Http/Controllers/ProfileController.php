<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Mail\ReminderDueMail;
use App\Models\Reminder;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $timezones = ['Europe/Bucharest', 'UTC', 'Europe/London', 'America/New_York'];

        return view('profile.edit', [
            'user' => $request->user(),
            'timezones' => $timezones,
            'locales' => config('app.supported_locales', ['ro', 'en']),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit', ['locale' => app()->getLocale()])->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    /**
     * Send a test email notification.
     */
    public function sendTestEmail(Request $request): RedirectResponse
    {
        $user = $request->user();

        // Create a dummy reminder for testing
        $testReminder = new Reminder([
            'title' => __('Test Reminder'),
            'description' => __('This is a test notification from Reminder Platform'),
            'due_date' => Carbon::now($user->timezone)->addDays(3),
            'recurrence_type' => 'none',
            'notify_before_days' => 3,
        ]);

        Mail::to($user->email)->send(new ReminderDueMail($testReminder, 'first_notice'));

        return Redirect::route('profile.edit', ['locale' => app()->getLocale()])->with('status', 'test-email-sent');
    }
}
