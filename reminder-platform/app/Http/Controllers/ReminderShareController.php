<?php

namespace App\Http\Controllers;

use App\Models\Reminder;
use App\Models\ReminderShare;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class ReminderShareController extends Controller
{
    public function store($locale, Reminder $reminder)
    {
        try {
            Log::info('ReminderShareController.store called', [
                'locale' => $locale,
                'reminder_id' => $reminder->id,
                'authenticated' => auth()->check(),
                'user_id' => auth()->id(),
                'reminder_user_id' => $reminder->user_id,
            ]);

            // Check if user owns the reminder
            if ($reminder->user_id !== auth()->id()) {
                Log::warning('Unauthorized share attempt', [
                    'reminder_id' => $reminder->id,
                    'reminder_user_id' => $reminder->user_id,
                    'auth_user_id' => auth()->id(),
                ]);
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }

            $share = $reminder->share;

            if (!$share) {
                $share = ReminderShare::create([
                    'reminder_id' => $reminder->id,
                    'token' => Str::random(32),
                ]);
                Log::info('Created new share', ['share_id' => $share->id, 'token' => substr($share->token, 0, 10)]);
            }

            $shareUrl = route('reminders.share.show', ['locale' => app()->getLocale(), 'token' => $share->token]);

            Log::info('Share created successfully', [
                'share_id' => $share->id,
                'share_url' => $shareUrl,
            ]);

            return response()->json([
                'success' => true,
                'share_url' => $shareUrl,
                'token' => $share->token,
            ]);
        } catch (\Exception $e) {
            Log::error('Share error: ' . $e->getMessage(), [
                'exception' => $e,
                'reminder_id' => $reminder->id ?? null,
            ]);
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($locale, Reminder $reminder)
    {
        $this->authorize('update', $reminder);

        $reminder->share()?->delete();

        return response()->json(['success' => true]);
    }

    public function show($locale, string $token)
    {
        Log::info('ReminderShareController.show called', [
            'locale' => $locale,
            'token' => substr($token, 0, 10) . '...',
        ]);

        $share = ReminderShare::where('token', $token)->firstOrFail();

        if ($share->isExpired()) {
            abort(410, 'This share link has expired.');
        }

        $reminder = $share->reminder->load('category');

        Log::info('Share view shown', [
            'share_id' => $share->id,
            'reminder_id' => $reminder->id,
        ]);

        return view('share.show', [
            'reminder' => $reminder,
            'share' => $share,
        ]);
    }
}
