<?php

namespace App\Http\Controllers;

use App\Models\ReminderCategory;
use App\Models\ReminderTemplate;
use App\Models\ReminderTemplateTranslation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TemplateController extends Controller
{
    public function index()
    {
        $templates = ReminderTemplate::with([
            'category.translations' => fn ($q) => $q->where('locale', app()->getLocale()),
            'translations' => fn ($q) => $q->whereIn('locale', [app()->getLocale(), 'en']),
        ])
            ->where(function ($q) {
                $q->whereNull('user_id')
                    ->orWhere('user_id', Auth::id());
            })
            ->orderByDesc('is_active')
            ->latest()
            ->paginate(15);

        return view('app.templates.index', compact('templates'));
    }

    public function create()
    {
        $this->authorize('admin');
        $categories = $this->availableCategories();

        return view('app.templates.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $this->authorize('admin');
        $data = $this->validatedData($request);

        $category = $this->availableCategories()->firstWhere('id', $data['category_id']);
        abort_unless($category, 403);

        $template = ReminderTemplate::create([
            'category_id' => $data['category_id'],
            'user_id' => Auth::id(),
            'default_recurrence_type' => $data['default_recurrence_type'],
            'default_recurrence_interval' => $data['default_recurrence_interval'],
            'default_notify_before_days' => $data['default_notify_before_days'],
            'default_due_month' => $data['default_due_month'],
            'default_due_day' => $data['default_due_day'],
            'is_active' => $data['is_active'] ?? true,
        ]);

        $this->saveTranslations($template, $data);

        return redirect()->route('templates.index', ['locale' => app()->getLocale()])->with('status', 'Sablon creat.');
    }

    public function edit($locale, ReminderTemplate $template)
    {
        $this->authorize('update', $template);
        $categories = $this->availableCategories();
        $translations = $template->translations()->get()->keyBy('locale');

        return view('app.templates.edit', compact('template', 'categories', 'translations'));
    }

    public function update(Request $request, $locale, ReminderTemplate $template)
    {
        $this->authorize('update', $template);
        $this->authorize('admin');

        $data = $this->validatedData($request);

        $template->update([
            'category_id' => $data['category_id'],
            'default_recurrence_type' => $data['default_recurrence_type'],
            'default_recurrence_interval' => $data['default_recurrence_interval'],
            'default_notify_before_days' => $data['default_notify_before_days'],
            'default_due_month' => $data['default_due_month'],
            'default_due_day' => $data['default_due_day'],
            'is_active' => $data['is_active'] ?? true,
        ]);

        $this->saveTranslations($template, $data);

        return redirect()->route('templates.index', ['locale' => $locale])->with('status', 'Sablon actualizat.');
    }

    public function destroy($locale, ReminderTemplate $template)
    {
        $this->authorize('delete', $template);
        $this->authorize('admin');
        $template->delete();

        return redirect()->route('templates.index', ['locale' => $locale])->with('status', 'Sablon sters.');
    }

    public function toggle($locale, ReminderTemplate $template)
    {
        $this->authorize('admin');
        $template->update(['is_active' => ! $template->is_active]);

        return back()->with('status', 'Stare sablon actualizata.');
    }

    protected function availableCategories()
    {
        return ReminderCategory::query()
            ->with(['translations' => fn ($q) => $q->where('locale', app()->getLocale())])
            ->where(function ($q) {
                $q->whereNull('user_id')->orWhere('user_id', Auth::id());
            })
            ->get();
    }

    protected function validatedData(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:reminder_categories,id'],
            'default_recurrence_type' => ['nullable', 'in:none,daily,weekly,monthly,yearly'],
            'default_recurrence_interval' => ['nullable', 'integer', 'min:1', 'max:365'],
            'default_notify_before_days' => ['nullable', 'integer', 'min:0', 'max:365'],
            'default_due_month' => ['nullable', 'integer', 'between:1,12'],
            'default_due_day' => ['nullable', 'integer', 'between:1,31'],
            'is_active' => ['sometimes', 'boolean'],
            'title_ro' => ['required', 'string', 'max:255'],
            'title_en' => ['required', 'string', 'max:255'],
            'description_ro' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
        ]);
    }

    protected function saveTranslations(ReminderTemplate $template, array $data): void
    {
        ReminderTemplateTranslation::updateOrCreate(
            ['template_id' => $template->id, 'locale' => 'ro'],
            ['title' => $data['title_ro'], 'description' => $data['description_ro'] ?? null],
        );

        ReminderTemplateTranslation::updateOrCreate(
            ['template_id' => $template->id, 'locale' => 'en'],
            ['title' => $data['title_en'], 'description' => $data['description_en'] ?? null],
        );
    }
}
