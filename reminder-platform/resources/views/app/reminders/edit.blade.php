<x-app-layout>
    <x-slot name="header">
        <div>
            <x-breadcrumbs :links="[['label' => __('app.menu.reminders'), 'url' => route('reminders.index')], ['label' => __('app.actions.edit')]]" />
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit reminder') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-6">
                <form method="POST" action="{{ route('reminders.update', $reminder) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700">{{ __('app.fields.title') }}</label>
                        <input type="text" name="title" value="{{ old('title', $reminder->title) }}" class="mt-1 block w-full border-gray-300 rounded-md" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">{{ __('app.fields.description') }}</label>
                        <textarea name="description" rows="3" class="mt-1 block w-full border-gray-300 rounded-md">{{ old('description', $reminder->description) }}</textarea>
                    </div>

                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('app.fields.category') }}</label>
                            <select name="category_id" class="mt-1 block w-full border-gray-300 rounded-md" required>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id', $reminder->category_id) == $category->id)>
                                        {{ optional($category->translations->first())->name ?? $category->slug }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('app.fields.due_date') }}</label>
                            <input type="date" name="due_date" value="{{ old('due_date', $reminder->due_date->format('Y-m-d')) }}" class="mt-1 block w-full border-gray-300 rounded-md" required>
                        </div>
                    </div>

                    <div class="grid md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('app.fields.recurrence_type') }}</label>
                            <select name="recurrence_type" class="mt-1 block w-full border-gray-300 rounded-md">
                                @foreach(['none','daily','weekly','monthly','yearly'] as $key)
                                    <option value="{{ $key }}" @selected(old('recurrence_type', $reminder->recurrence_type) === $key)>{{ __('app.recurrence.'.$key) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('app.fields.recurrence_interval') }}</label>
                            <input type="number" name="recurrence_interval" min="1" value="{{ old('recurrence_interval', $reminder->recurrence_interval) }}" class="mt-1 block w-full border-gray-300 rounded-md">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('app.fields.notify_before') }}</label>
                            <input type="number" name="notify_before_days" min="0" value="{{ old('notify_before_days', $reminder->notify_before_days) }}" class="mt-1 block w-full border-gray-300 rounded-md" required>
                        </div>
                    </div>

                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('app.fields.notify_second') }}</label>
                            <input type="number" name="second_notify_before_days" min="0" value="{{ old('second_notify_before_days', $reminder->second_notify_before_days) }}" class="mt-1 block w-full border-gray-300 rounded-md">
                        </div>
                        <div class="flex items-center gap-2 mt-6">
                            <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300" @checked(old('is_active', $reminder->is_active))>
                            <span class="text-sm text-gray-700">{{ __('app.fields.active') }}</span>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-4">
                        <a href="{{ route('reminders.index') }}" class="text-sm text-gray-600">{{ __('app.actions.back') }}</a>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-500">{{ __('app.actions.save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
