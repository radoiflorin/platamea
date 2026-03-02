<?php

namespace App\Http\Controllers;

use App\Models\Reminder;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CalendarController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = Auth::user();
        $tz = $user->timezone ?? config('app.timezone');
        $current = $request->filled('month')
            ? Carbon::parse($request->input('month'))->startOfMonth()
            : Carbon::now($tz)->startOfMonth();

        $start = $current->copy()->startOfWeek();
        $end = $current->copy()->endOfMonth()->endOfWeek();

        $reminders = Reminder::with('category')
            ->where('user_id', $user->id)
            ->whereBetween('due_date', [$start->toDateString(), $end->toDateString()])
            ->orderBy('due_date')
            ->get()
            ->groupBy(fn ($reminder) => $reminder->due_date->format('Y-m-d'));

        return view('app.calendar.index', [
            'current' => $current,
            'start' => $start,
            'end' => $end,
            'reminders' => $reminders,
        ]);
    }
}
