<?php

namespace App\Http\Controllers;

use App\Models\Reminder;
use App\Models\ReminderCategory;
use App\Models\ReminderTemplate;
use App\Models\ReminderTemplateTranslation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReminderController extends Controller
{
    public function index()
    {
        $active = Reminder::with(['category.translations' => fn ($q) => $q->where('locale', app()->getLocale())])
            ->where('user_id', Auth::id())
            ->where('is_active', true)
            ->orderBy('due_date')
            ->paginate(12);

        $resolved = Reminder::with(['category.translations' => fn ($q) => $q->where('locale', app()->getLocale())])
            ->where('user_id', Auth::id())
            ->where('is_active', false)
            ->orderByDesc('completed_at')
            ->limit(10)
            ->get();

        return view('app.reminders.index', [
            'reminders' => $active,
            'resolvedReminders' => $resolved,
        ]);
    }

    public function create(Request $request)
    {
        $categories = $this->availableCategories();
        $templates = $this->availableTemplates();
        $prefill = null;

        if ($request->filled('template')) {
            $prefill = $this->prefillFromTemplate((int) $request->input('template'));
        }

        return view('app.reminders.create', compact('categories', 'templates', 'prefill'));
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);

        $category = $this->availableCategories()->firstWhere('id', $data['category_id']);
        abort_unless($category, 403);

        Reminder::create([
            ...$data,
            'user_id' => Auth::id(),
            'timezone' => Auth::user()->timezone,
            'notification_channel' => 'email',
        ]);

        return redirect()->route('reminders.index')->with('status', 'Reminder creat.');
    }

    public function edit($locale, Reminder $reminder)
    {
        $this->authorize('update', $reminder);

        $categories = $this->availableCategories();
        $templates = $this->availableTemplates();

        return view('app.reminders.edit', compact('reminder', 'categories', 'templates'));
    }

    public function update(Request $request, $locale, Reminder $reminder)
    {
        $this->authorize('update', $reminder);

        $data = $this->validatedData($request);

        $category = $this->availableCategories()->firstWhere('id', $data['category_id']);
        abort_unless($category, 403);

        $reminder->update($data);

        return redirect()->route('reminders.index', ['locale' => $locale])->with('status', 'Reminder actualizat.');
    }

    public function destroy($locale, Reminder $reminder)
    {
        $this->authorize('delete', $reminder);

        $reminder->delete();

        return redirect()->route('reminders.index', ['locale' => $locale])->with('status', 'Reminder sters.');
    }

    public function complete($locale, Reminder $reminder)
    {
        $this->authorize('update', $reminder);
        $reminder->update([
            'is_active' => false,
            'completed_at' => now(),
        ]);

        return redirect()->route('reminders.index', ['locale' => $locale])->with('status', 'Reminder marcat ca rezolvat.');
    }

    public function duplicate($locale, Reminder $reminder)
    {
        $this->authorize('view', $reminder);

        $copy = $reminder->replicate([
            'last_notified_at',
            'created_at',
            'updated_at',
            'completed_at',
        ]);
        $copy->title = 'Copie - '.$reminder->title;
        $copy->is_active = true;
        $copy->completed_at = null;
        $copy->save();

        return redirect()->route('reminders.edit', ['locale' => $locale, 'reminder' => $copy])->with('status', 'Reminder duplicat. Editeaza-l mai jos.');
    }

    public function reactivate($locale, Reminder $reminder)
    {
        $this->authorize('update', $reminder);

        $reminder->update([
            'is_active' => true,
            'completed_at' => null,
        ]);

        return redirect()->route('reminders.index', ['locale' => $locale])->with('status', 'Reminder reactivat.');
    }

    protected function validatedData(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category_id' => ['required', 'exists:reminder_categories,id'],
            'due_date' => ['required', 'date', 'after_or_equal:today'],
            'recurrence_type' => ['required', 'in:none,daily,weekly,monthly,yearly'],
            'recurrence_interval' => ['nullable', 'integer', 'min:1', 'max:365'],
            'notify_before_days' => ['required', 'integer', 'min:0', 'max:365'],
            'second_notify_before_days' => ['nullable', 'integer', 'min:0', 'max:365'],
            'notification_channel' => ['sometimes', 'in:email'],
            'is_active' => ['sometimes', 'boolean'],
        ]);
    }

    protected function availableCategories()
    {
        return ReminderCategory::query()
            ->with(['translations' => fn ($q) => $q->where('locale', app()->getLocale())])
            ->where(function ($q) {
                $q->whereNull('user_id')->orWhere('user_id', Auth::id());
            })
            ->orderByDesc('is_system')
            ->orderBy('slug')
            ->get();
    }

    protected function availableTemplates()
    {
        $locale = app()->getLocale();

        return ReminderTemplate::query()
            ->with(['translations' => fn ($q) => $q->where('locale', $locale)])
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('user_id')->orWhere('user_id', Auth::id());
            })
            ->get()
            ->map(function (ReminderTemplate $template) use ($locale) {
                $title = $template->translations->first()?->title
                    ?? ReminderTemplateTranslation::where('template_id', $template->id)->where('locale', 'en')->value('title')
                    ?? 'Template '.$template->id;

                return [
                    'id' => $template->id,
                    'category_id' => $template->category_id,
                    'title' => $title,
                ];
            });
    }

    protected function prefillFromTemplate(int $templateId): ?array
    {
        $template = ReminderTemplate::query()
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('user_id')->orWhere('user_id', Auth::id());
            })
            ->find($templateId);

        if (! $template) {
            return null;
        }

        $translation = $template->translations()->where('locale', app()->getLocale())->first();

        return [
            'title' => $translation?->title,
            'description' => $translation?->description,
            'category_id' => $template->category_id,
            'recurrence_type' => $template->default_recurrence_type ?? 'none',
            'recurrence_interval' => $template->default_recurrence_interval,
            'notify_before_days' => $template->default_notify_before_days ?? 3,
        ];
    }
}
