<?php

namespace App\Http\Controllers;

use App\Models\Reminder;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = Auth::user();
        $tz = $user->timezone ?? config('app.timezone');
        $today = Carbon::now($tz)->startOfDay();
        $nextWeek = $today->copy()->addDays(7);

        $upcoming = Reminder::with(['category.translations' => fn ($q) => $q->where('locale', app()->getLocale())])
            ->where('user_id', $user->id)
            ->whereBetween('due_date', [$today->toDateString(), $nextWeek->toDateString()])
            ->orderBy('due_date')
            ->get();

        $overdue = Reminder::with(['category.translations' => fn ($q) => $q->where('locale', app()->getLocale())])
            ->where('user_id', $user->id)
            ->where('due_date', '<', $today->toDateString())
            ->where('is_active', true)
            ->orderBy('due_date')
            ->get();

        $byCategory = Reminder::selectRaw('category_id, count(*) as total')
            ->where('user_id', $user->id)
            ->groupBy('category_id')
            ->with(['category.translations' => fn ($q) => $q->where('locale', app()->getLocale())])
            ->get();

        return view('dashboard', compact('upcoming', 'overdue', 'byCategory', 'today'));
    }
}
