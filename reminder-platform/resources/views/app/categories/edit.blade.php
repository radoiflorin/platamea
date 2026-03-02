<x-app-layout>
    <x-slot name="header">
        <div>
            <x-breadcrumbs :links="[['label' => __('app.menu.categories'), 'url' => route('categories.index')], ['label' => __('app.actions.edit')]]" />
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('app.actions.edit') }} {{ __('app.menu.categories') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-6">
                <form method="POST" action="{{ route('categories.update', $category) }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-sm font-medium text-gray-700">{{ __('Name') }}</label>
                        <input type="text" name="name" value="{{ old('name', optional($translation)->name ?? '') }}" class="mt-1 block w-full border-gray-300 rounded-md" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">{{ __('Description') }}</label>
                        <textarea name="description" rows="3" class="mt-1 block w-full border-gray-300 rounded-md">{{ old('description', optional($translation)->description) }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">{{ __('Icon (optional)') }}</label>
                        <input type="text" name="icon" value="{{ old('icon', $category->icon) }}" class="mt-1 block w-full border-gray-300 rounded-md">
                    </div>
                    <div class="flex justify-end gap-3">
                        <a href="{{ route('categories.index') }}" class="text-sm text-gray-600">{{ __('app.actions.back') }}</a>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-500">{{ __('app.actions.save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
