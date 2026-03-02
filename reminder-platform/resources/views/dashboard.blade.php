<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Dashboard
            </h2>
            <span class="text-sm text-gray-500">{{ $today->format('d M Y') }}</span>
        </div>
    </x-slot>

    <div class="py-8 space-y-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid md:grid-cols-3 gap-4">
            <div class="bg-white shadow-sm sm:rounded-lg p-4 border border-gray-100">
                <p class="text-sm text-gray-500">{{ __('In urmatoarele 7 zile') }}</p>
                <p class="text-3xl font-semibold text-gray-900">{{ $upcoming->count() }}</p>
            </div>
            <div class="bg-white shadow-sm sm:rounded-lg p-4 border border-gray-100">
                <p class="text-sm text-gray-500">{{ __('Restante') }}</p>
                <p class="text-3xl font-semibold text-gray-900">{{ $overdue->count() }}</p>
            </div>
            <div class="bg-white shadow-sm sm:rounded-lg p-4 border border-gray-100">
                <p class="text-sm text-gray-500">{{ __('Categorii active') }}</p>
                <p class="text-3xl font-semibold text-gray-900">{{ $byCategory->count() }}</p>
            </div>
        </div>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid lg:grid-cols-2 gap-6">
            <div class="bg-white shadow-sm sm:rounded-lg border border-gray-100">
                <div class="p-4 border-b border-gray-200 flex items-center justify-between">
                    <p class="font-semibold text-gray-900">{{ __('In 7 zile') }}</p>
                    <a class="text-sm text-indigo-600 hover:underline" href="{{ route('reminders.index') }}">{{ __('Vezi tot') }}</a>
                </div>
                <div class="p-4 space-y-3">
                    @forelse($upcoming as $reminder)
                        <div class="flex items-center justify-between border border-gray-100 rounded-md p-3 hover:bg-gray-50">
                            <div>
                                <p class="font-semibold text-gray-900">{{ $reminder->title }}</p>
                                <p class="text-sm text-gray-500">
                                    {{ optional($reminder->category->translations->first())->name ?? $reminder->category?->slug }}
                                </p>
                            </div>
                            <span class="text-sm text-gray-700">{{ $reminder->due_date->format('d M') }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">Niciun reminder in perioada urmatoare.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg border border-gray-100">
                <div class="p-4 border-b border-gray-200 flex items-center justify-between">
                    <p class="font-semibold text-gray-900">{{ __('Restante') }}</p>
                </div>
                <div class="p-4 space-y-3">
                    @forelse($overdue as $reminder)
                        <div class="flex items-center justify-between border border-gray-100 rounded-md p-3 hover:bg-gray-50">
                            <div>
                                <p class="font-semibold text-gray-900">{{ $reminder->title }}</p>
                                <p class="text-sm text-gray-500">
                                    {{ optional($reminder->category->translations->first())->name ?? $reminder->category?->slug }}
                                </p>
                            </div>
                            <span class="text-sm text-red-600">{{ $reminder->due_date->format('d M') }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">Nimic restant. Felicitari!</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg border border-gray-100">
                <div class="p-4 border-b border-gray-200">
                    <p class="font-semibold text-gray-900">{{ __('Statistici pe categorie') }}</p>
                </div>
                <div class="p-4">
                    <table class="w-full text-sm text-left">
                        <thead class="text-gray-500">
                            <tr>
                                <th class="py-2">{{ __('Category') }}</th>
                                <th class="py-2 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($byCategory as $item)
                                <tr class="border-t border-gray-100">
                                    <td class="py-2">
                                        {{ optional($item->category->translations->first())->name ?? $item->category?->slug ?? 'N/A' }}
                                    </td>
                                    <td class="py-2 text-right">{{ $item->total }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="py-2 text-gray-500" colspan="2">Nu exista remindere inca.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
