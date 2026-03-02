<?php

namespace App\Http\Controllers;

use App\Models\Reminder;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ReminderExportController extends Controller
{
    public function __invoke()
    {
        return $this->ics();
    }

    public function ics()
    {
        $user = Auth::user();
        $reminders = Reminder::where('user_id', $user->id)
            ->where('is_active', true)
            ->orderBy('due_date')
            ->get();

        $timezone = $user->timezone ?? 'UTC';

        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//Reminder Platform//EN',
            'CALSCALE:GREGORIAN',
            'X-WR-TIMEZONE:'.$timezone,
        ];

        foreach ($reminders as $reminder) {
            $due = Carbon::parse($reminder->due_date, $timezone)->format('Ymd');
            $uid = Str::uuid();
            $lines = array_merge($lines, [
                'BEGIN:VEVENT',
                'UID:'.$uid,
                'DTSTAMP:'.Carbon::now('UTC')->format('Ymd\THis\Z'),
                'SUMMARY:'.str_replace(["\r", "\n"], ' ', $reminder->title),
                'DESCRIPTION:'.str_replace(["\r", "\n"], ' ', (string) $reminder->description),
                'DTSTART;VALUE=DATE:'.$due,
                'DTEND;VALUE=DATE:'.$due,
                'END:VEVENT',
            ]);
        }

        $lines[] = 'END:VCALENDAR';

        $content = implode("\r\n", $lines);

        return response($content, 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="reminders.ics"',
        ]);
    }

    public function csv()
    {
        $user = Auth::user();
        $reminders = Reminder::where('user_id', $user->id)
            ->where('is_active', true)
            ->with('category')
            ->orderBy('due_date')
            ->get();

        $output = fopen('php://memory', 'r+');

        // Header
        fputcsv($output, [
            __('Title'),
            __('Description'),
            __('Category'),
            __('Due Date'),
            __('Recurrence'),
            __('Interval'),
            __('Notify Before'),
        ]);

        // Rows
        foreach ($reminders as $reminder) {
            $categoryName = $reminder->category?->translations
                ->firstWhere('locale', app()->getLocale())?->name
                ?? $reminder->category?->slug
                ?? '';

            fputcsv($output, [
                $reminder->title,
                $reminder->description,
                $categoryName,
                $reminder->due_date?->format('d.m.Y'),
                __('app.recurrence.'.$reminder->recurrence_type),
                $reminder->recurrence_interval ?? '-',
                $reminder->notify_before_days.' '.__('days'),
            ]);
        }

        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="reminders.csv"',
        ]);
    }
}
