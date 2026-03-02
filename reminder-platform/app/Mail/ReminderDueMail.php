<?php

namespace App\Mail;

use App\Models\Reminder;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;

class ReminderDueMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Reminder $reminder, public string $reason)
    {
    }

    public function build(): self
    {
        $locale = $this->reminder->user->locale ?? config('app.locale');
        $reasonLabel = match ($this->reason) {
            'due_date' => __('emails.reason_due_date', locale: $locale),
            'first_notice' => __('emails.reason_first', locale: $locale),
            'second_notice' => __('emails.reason_second', locale: $locale),
            default => Str::headline($this->reason),
        };

        return $this->locale($locale)
            ->subject(__('emails.reminder_subject', ['title' => $this->reminder->title], $locale))
            ->markdown('emails.reminder_due', [
                'reminder' => $this->reminder,
                'reason' => $reasonLabel,
                'locale' => $locale,
            ]);
    }
}
