<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Sabloane
            </h2>
            <a href="{{ route('templates.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500">
                Adauga sablon
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <table class="w-full text-sm">
                        <thead class="text-gray-500 border-b">
                            <tr>
                                <th class="py-2 text-left">{{ __('Title') }}</th>
                                <th class="py-2 text-left">{{ __('Category') }}</th>
                                <th class="py-2 text-left">{{ __('Recurrence') }}</th>
                                <th class="py-2 text-left">{{ __('Notify') }}</th>
                                <th class="py-2 text-left">{{ __('Type') }}</th>
                                <th class="py-2 text-left">{{ __('app.fields.active') }}</th>
                                <th class="py-2 text-right">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($templates as $template)
                                @php
                                    $title = optional($template->translations->firstWhere('locale', app()->getLocale()))->title
                                        ?? optional($template->translations->firstWhere('locale', 'en'))->title;
                                @endphp
                                <tr class="border-b">
                                    <td class="py-3">{{ $title }}</td>
                                    <td class="py-3 text-gray-600">{{ optional($template->category->translations->first())->name ?? $template->category?->slug }}</td>
                                    <td class="py-3 text-gray-600">{{ $template->default_recurrence_type ?? 'none' }}</td>
                                    <td class="py-3 text-gray-600">{{ $template->default_notify_before_days ?? '-' }}</td>
                                    <td class="py-3 text-gray-600">{{ $template->user_id ? 'Personal' : 'Sistem' }}</td>
                                    <td class="py-3 text-gray-600">
                                        {{ $template->is_active ? __('Yes') : __('No') }}
                                        @if(Auth::user()->is_admin)
                                            <form action="{{ route('admin.templates.toggle', $template) }}" method="POST" class="inline-block ms-2">
                                                @csrf
                                                <button class="text-xs text-indigo-600">{{ $template->is_active ? __('Deactivate') : __('Activate') }}</button>
                                            </form>
                                        @endif
                                    </td>
                                    <td class="py-3 text-right space-x-2">
                                        @can('update', $template)
                                            <a href="{{ route('templates.edit', $template) }}" class="text-indigo-600">{{ __('app.actions.edit') }}</a>
                                        @endcan
                                        @can('delete', $template)
                                            <form action="{{ route('templates.destroy', $template) }}" method="POST" class="inline-block" onsubmit="return confirm('{{ __('Delete template?') }}');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="text-red-600">{{ __('app.actions.delete') }}</button>
                                            </form>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="py-3 text-gray-500" colspan="6">Nu exista sabloane.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-4">
                        {{ $templates->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
