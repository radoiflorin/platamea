<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create reminder') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-6">
                <form method="POST" action="{{ route('reminders.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700">{{ __('Template') }}</label>
                        <select onchange="if(this.value){ window.location = '{{ route('reminders.create') }}?template=' + this.value }" class="mt-1 block w-full border-gray-300 rounded-md">
                            <option value="">{{ __('Choose template (optional)') }}</option>
                            @foreach($templates as $template)
                                <option value="{{ $template['id'] }}">{{ $template['title'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">{{ __('app.fields.title') }}</label>
                        <input type="text" name="title" value="{{ old('title', $prefill['title'] ?? '') }}" class="mt-1 block w-full border-gray-300 rounded-md" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">{{ __('app.fields.description') }}</label>
                        <textarea name="description" rows="3" class="mt-1 block w-full border-gray-300 rounded-md">{{ old('description', $prefill['description'] ?? '') }}</textarea>
                    </div>

                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('app.fields.category') }}</label>
                            <select name="category_id" class="mt-1 block w-full border-gray-300 rounded-md" required>
                                <option value="">{{ __('Select') }}</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id', $prefill['category_id'] ?? '') == $category->id)>
                                        {{ optional($category->translations->first())->name ?? $category->slug }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('app.fields.due_date') }}</label>
                            <input type="date" name="due_date" value="{{ old('due_date') }}" class="mt-1 block w-full border-gray-300 rounded-md" required>
                        </div>
                    </div>

                    <div class="grid md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('app.fields.recurrence_type') }}</label>
                            <select name="recurrence_type" class="mt-1 block w-full border-gray-300 rounded-md">
                                @foreach(config('app.supported_locales') as $unused)
                                    @break
                                @endforeach
                                @foreach(['none','daily','weekly','monthly','yearly'] as $key)
                                    <option value="{{ $key }}" @selected(old('recurrence_type', $prefill['recurrence_type'] ?? 'none') === $key)>{{ __('app.recurrence.'.$key) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('app.fields.recurrence_interval') }}</label>
                            <input type="number" name="recurrence_interval" min="1" value="{{ old('recurrence_interval', $prefill['recurrence_interval'] ?? '') }}" class="mt-1 block w-full border-gray-300 rounded-md">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('app.fields.notify_before') }}</label>
                            <input type="number" name="notify_before_days" min="0" value="{{ old('notify_before_days', $prefill['notify_before_days'] ?? 3) }}" class="mt-1 block w-full border-gray-300 rounded-md" required>
                        </div>
                    </div>

                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('app.fields.notify_second') }}</label>
                            <input type="number" name="second_notify_before_days" min="0" value="{{ old('second_notify_before_days') }}" class="mt-1 block w-full border-gray-300 rounded-md">
                        </div>
                        <div class="flex items-center gap-2 mt-6">
                            <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300" checked>
                            <span class="text-sm text-gray-700">{{ __('app.fields.active') }}</span>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-4">
                        <a href="{{ route('reminders.index') }}" class="text-sm text-gray-600">{{ __('app.actions.cancel') }}</a>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-500">{{ __('app.actions.save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
