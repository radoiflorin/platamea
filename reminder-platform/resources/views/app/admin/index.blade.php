<x-app-layout>
    <x-slot name="header">
        <div>
            <x-breadcrumbs :links="[['label' => __('app.menu.admin')]]" />
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('app.menu.admin') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-8 space-y-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p class="text-sm text-gray-600">{{ __('Remindere totale') }}: {{ $remindersCount }}</p>
            </div>
        </div>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid lg:grid-cols-2 gap-6">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-4 border-b border-gray-100 flex items-center justify-between">
                    <p class="font-semibold text-gray-900">{{ __('app.menu.categories') }}</p>
                </div>
                <div class="p-4">
                    <table class="w-full text-sm">
                        <thead class="text-gray-500 border-b">
                            <tr>
                                <th class="py-2 text-left">{{ __('Name') }}</th>
                                <th class="py-2 text-left">{{ __('Type') }}</th>
                                <th class="py-2 text-left">{{ __('app.fields.active') }}</th>
                                <th class="py-2 text-right">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $category)
                                <tr class="border-b">
                                    <td class="py-2">{{ optional($category->translations->first())->name ?? $category->slug }}</td>
                                    <td class="py-2 text-gray-600">{{ $category->is_system ? 'Sistem' : 'Personal' }}</td>
                                    <td class="py-2 text-gray-600">{{ $category->is_active ? __('app.fields.yes') : __('app.fields.no') }}</td>
                                    <td class="py-2 text-right">
                                        <form action="{{ route('admin.categories.toggle', $category) }}" method="POST">
                                            @csrf
                                            <button class="text-indigo-600 text-xs">{{ $category->is_active ? __('app.actions.deactivate') : __('app.actions.activate') }}</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-4 border-b border-gray-100 flex items-center justify-between">
                    <p class="font-semibold text-gray-900">{{ __('app.menu.templates') }}</p>
                </div>
                <div class="p-4">
                    <table class="w-full text-sm">
                        <thead class="text-gray-500 border-b">
                            <tr>
                                <th class="py-2 text-left">{{ __('Title') }}</th>
                                <th class="py-2 text-left">{{ __('Category') }}</th>
                                <th class="py-2 text-left">{{ __('app.fields.active') }}</th>
                                <th class="py-2 text-right">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($templates as $template)
                                @php
                                    $title = optional($template->translations->firstWhere('locale', app()->getLocale()))->title
                                        ?? optional($template->translations->firstWhere('locale', 'en'))->title
                                        ?? 'N/A';
                                @endphp
                                <tr class="border-b">
                                    <td class="py-2">{{ $title }}</td>
                                    <td class="py-2 text-gray-600">{{ optional($template->category->translations->first())->name ?? $template->category?->slug }}</td>
                                    <td class="py-2 text-gray-600">{{ $template->is_active ? __('app.fields.yes') : __('app.fields.no') }}</td>
                                    <td class="py-2 text-right">
                                        <form action="{{ route('admin.templates.toggle', $template) }}" method="POST">
                                            @csrf
                                            <button class="text-indigo-600 text-xs">{{ $template->is_active ? __('app.actions.deactivate') : __('app.actions.activate') }}</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
