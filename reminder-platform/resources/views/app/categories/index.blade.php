<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Categorii
            </h2>
            <a href="{{ route('categories.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500">
                Adauga categorie
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <table class="w-full text-sm">
                        <thead class="text-gray-500 border-b">
                            <tr>
                                <th class="py-2 text-left">{{ __('Name') }}</th>
                                <th class="py-2 text-left">{{ __('Type') }}</th>
                                <th class="py-2 text-left">{{ __('Active') }}</th>
                                <th class="py-2 text-right">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $category)
                                <tr class="border-b">
                                    <td class="py-3">
                                        {{ optional($category->translations->first())->name ?? $category->slug }}
                                    </td>
                                    <td class="py-3 text-gray-600">
                                        {{ $category->is_system ? 'Sistem' : 'Personal' }}
                                    </td>
                                    <td class="py-3 text-gray-600">
                                        {{ $category->is_active ? __('Yes') : __('No') }}
                                        @if(Auth::user()->is_admin)
                                            <form action="{{ route('admin.categories.toggle', $category) }}" method="POST" class="inline-block ms-2">
                                                @csrf
                                                <button class="text-xs text-indigo-600">{{ $category->is_active ? __('Deactivate') : __('Activate') }}</button>
                                            </form>
                                        @endif
                                    </td>
                                    <td class="py-3 text-right space-x-2">
                                        @if(! $category->is_system)
                                            <a href="{{ route('categories.edit', $category) }}" class="text-indigo-600">{{ __('app.actions.edit') }}</a>
                                            <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline-block" onsubmit="return confirm('{{ __('Delete category?') }}');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="text-red-600">{{ __('app.actions.delete') }}</button>
                                            </form>
                                        @else
                                            <span class="text-xs text-gray-500">protejat</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="py-3 text-gray-500" colspan="3">Nu exista categorii.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
