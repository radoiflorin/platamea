<?php

namespace App\Http\Controllers;

use App\Models\ReminderCategory;
use App\Models\ReminderTemplate;
use App\Models\Reminder;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function __invoke()
    {
        $this->authorize('admin');

        $categories = ReminderCategory::with('translations')->orderByDesc('is_system')->get();
        $templates = ReminderTemplate::with(['translations', 'category.translations'])->orderByDesc('is_active')->get();
        $remindersCount = Reminder::count();

        return view('app.admin.index', compact('categories', 'templates', 'remindersCount'));
    }
}
