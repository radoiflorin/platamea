<x-app-layout>
    <x-slot name="header">
        <div>
            <x-breadcrumbs :links="[['label' => __('app.menu.templates'), 'url' => route('templates.index')], ['label' => __('app.actions.add')]]" />
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('app.actions.add') }} {{ __('app.menu.templates') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-6">
                <form method="POST" action="{{ route('templates.store') }}" class="space-y-4">
                    @csrf
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('app.fields.category') }}</label>
                            <select name="category_id" class="mt-1 block w-full border-gray-300 rounded-md" required>
                                <option value="">{{ __('Select') }}</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">
                                        {{ optional($category->translations->first())->name ?? $category->slug }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('app.fields.notify_before') }}</label>
                            <input type="number" name="default_notify_before_days" value="{{ old('default_notify_before_days', 7) }}" class="mt-1 block w-full border-gray-300 rounded-md">
                        </div>
                    </div>

                    <div class="grid md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('app.fields.recurrence_type') }}</label>
                            <select name="default_recurrence_type" class="mt-1 block w-full border-gray-300 rounded-md">
                                @foreach(['none','daily','weekly','monthly','yearly'] as $key)
                                    <option value="{{ $key }}">{{ __('app.recurrence.'.$key) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('app.fields.recurrence_interval') }}</label>
                            <input type="number" name="default_recurrence_interval" min="1" value="{{ old('default_recurrence_interval') }}" class="mt-1 block w-full border-gray-300 rounded-md">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Zi luna (optional)</label>
                            <input type="number" name="default_due_day" min="1" max="31" value="{{ old('default_due_day') }}" class="mt-1 block w-full border-gray-300 rounded-md">
                        </div>
                    </div>

                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Titlu RO</label>
                            <input type="text" name="title_ro" value="{{ old('title_ro') }}" class="mt-1 block w-full border-gray-300 rounded-md" required>
                            <textarea name="description_ro" rows="3" class="mt-2 block w-full border-gray-300 rounded-md" placeholder="Descriere RO">{{ old('description_ro') }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Titlu EN</label>
                            <input type="text" name="title_en" value="{{ old('title_en') }}" class="mt-1 block w-full border-gray-300 rounded-md" required>
                            <textarea name="description_en" rows="3" class="mt-2 block w-full border-gray-300 rounded-md" placeholder="Description EN">{{ old('description_en') }}</textarea>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300" checked>
                        <span class="text-sm text-gray-700">{{ __('app.fields.active') }}</span>
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('templates.index') }}" class="text-sm text-gray-600">{{ __('app.actions.cancel') }}</a>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-500">{{ __('app.actions.save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
