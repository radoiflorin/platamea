<?php

namespace App\Http\Controllers;

use App\Models\ReminderCategory;
use App\Models\ReminderCategoryTranslation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = $this->availableCategories();

        return view('app.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('app.categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:50'],
        ]);

        $slugBase = Str::slug($data['name']);
        $slug = $slugBase;
        $i = 1;
        while (ReminderCategory::where('slug', $slug)->exists()) {
            $slug = "{$slugBase}-{$i}";
            $i++;
        }

        $category = ReminderCategory::create([
            'slug' => $slug,
            'icon' => $data['icon'] ?? null,
            'is_system' => false,
            'user_id' => Auth::id(),
        ]);

        $this->saveTranslations($category, $data['name'], $data['description'] ?? null);

        return redirect()->route('categories.index', ['locale' => app()->getLocale()])->with('status', 'Categorie creata.');
    }

    public function edit($locale, ReminderCategory $category)
    {
        $this->authorize('update', $category);

        $translation = $category->translations()->where('locale', app()->getLocale())->first();

        return view('app.categories.edit', compact('category', 'translation'));
    }

    public function update(Request $request, $locale, ReminderCategory $category)
    {
        $this->authorize('update', $category);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:50'],
        ]);

        $category->update([
            'icon' => $data['icon'] ?? $category->icon,
        ]);

        $this->saveTranslations($category, $data['name'], $data['description'] ?? null);

        return redirect()->route('categories.index', ['locale' => $locale])->with('status', 'Categorie actualizata.');
    }

    public function destroy($locale, ReminderCategory $category)
    {
        $this->authorize('delete', $category);

        $category->delete();

        return redirect()->route('categories.index', ['locale' => $locale])->with('status', 'Categorie stearsa.');
    }

    public function toggle($locale, ReminderCategory $category)
    {
        $this->authorize('admin');
        $category->update(['is_active' => ! $category->is_active]);

        return back()->with('status', 'Stare categorie actualizata.');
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

    protected function saveTranslations(ReminderCategory $category, string $name, ?string $description): void
    {
        foreach (config('app.supported_locales') as $locale) {
            ReminderCategoryTranslation::updateOrCreate(
                ['category_id' => $category->id, 'locale' => $locale],
                [
                    'name' => $locale === app()->getLocale() ? $name : ($category->translations()->where('locale', $locale)->value('name') ?? $name),
                    'description' => $description,
                ]
            );
        }
    }
}
