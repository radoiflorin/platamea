<?php

namespace App\Services;

use App\Mail\ReminderDueMail;
use App\Models\Reminder;
use App\Models\ReminderNotification;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class ReminderEngine
{
    public function sendDueReminders(): int
    {
        $totalQueued = 0;

        User::query()->chunk(100, function (Collection $users) use (&$totalQueued) {
            foreach ($users as $user) {
                try {
                    $timezone = $user->timezone ?? config('app.timezone', 'UTC');
                    $today = Carbon::now($timezone)->startOfDay();
                    App::setLocale($user->locale ?? config('app.locale'));

                    $reminders = Reminder::query()
                        ->where('user_id', $user->id)
                        ->where('is_active', true)
                        ->get()
                        ->filter(fn (Reminder $reminder) => $this->shouldNotifyToday($reminder, $today));

                    foreach ($reminders as $reminder) {
                        if ($reminder->last_notified_at && $reminder->last_notified_at->isSameDay($today)) {
                            continue;
                        }

                        $reason = $this->notificationReason($reminder, $today);

                        Mail::to($user->email)->queue(new ReminderDueMail($reminder, $reason));

                        ReminderNotification::create([
                            'reminder_id' => $reminder->id,
                            'channel' => $reminder->notification_channel,
                            'status' => 'sent',
                            'sent_at' => Carbon::now($timezone),
                            'meta' => ['reason' => $reason],
                        ]);

                        $reminder->forceFill([
                            'last_notified_at' => Carbon::now($timezone),
                            'due_date' => $this->nextDueDate($reminder),
                        ])->save();

                        $totalQueued++;
                    }
                } catch (\Throwable $e) {
                    Log::error('ReminderEngine error', [
                        'user_id' => $user->id,
                        'message' => $e->getMessage(),
                    ]);
                }
            }
        });

        return $totalQueued;
    }

    protected function shouldNotifyToday(Reminder $reminder, Carbon $today): bool
    {
        $tz = $reminder->timezone ?? config('app.timezone');
        $dueDate = $reminder->due_date?->copy()->setTimezone($tz)->startOfDay();
        if (! $dueDate) {
            return false;
        }

        $firstNotice = $dueDate->copy()->subDays($reminder->notify_before_days ?? 0);
        $secondNotice = $reminder->second_notify_before_days
            ? $dueDate->copy()->subDays($reminder->second_notify_before_days)
            : null;

        return $today->equalTo($dueDate)
            || $today->equalTo($firstNotice)
            || ($secondNotice && $today->equalTo($secondNotice));
    }

    protected function notificationReason(Reminder $reminder, Carbon $today): string
    {
        $dueDate = $reminder->due_date?->copy()->startOfDay();
        $firstNotice = $dueDate?->copy()->subDays($reminder->notify_before_days ?? 0);
        $secondNotice = $reminder->second_notify_before_days
            ? $dueDate?->copy()->subDays($reminder->second_notify_before_days)
            : null;

        return match (true) {
            $dueDate && $today->equalTo($dueDate) => 'due_date',
            $secondNotice && $today->equalTo($secondNotice) => 'second_notice',
            $firstNotice && $today->equalTo($firstNotice) => 'first_notice',
            default => 'unknown',
        };
    }

    protected function nextDueDate(Reminder $reminder): ?Carbon
    {
        if ($reminder->recurrence_type === 'none') {
            return $reminder->due_date;
        }

        $interval = $reminder->recurrence_interval ?: 1;
        $next = $reminder->due_date?->copy();

        return match ($reminder->recurrence_type) {
            'daily' => $next?->addDays($interval),
            'weekly' => $next?->addWeeks($interval),
            'monthly' => $next?->addMonths($interval),
            'yearly' => $next?->addYears($interval),
            default => $reminder->due_date,
        };
    }
}
