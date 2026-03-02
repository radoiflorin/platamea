<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <x-breadcrumbs :links="[['label' => __('app.menu.reminders')]]" />
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('app.menu.reminders') }}
                </h2>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('calendar') }}" class="text-sm text-indigo-600">{{ __('app.menu.calendar') }}</a>
                <a href="{{ route('reminders.export.csv') }}" class="inline-flex items-center px-4 py-2 bg-slate-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-slate-500">
                    <i class="bi bi-download mr-1"></i> CSV
                </a>
                <a href="{{ route('reminders.export.ics') }}" class="inline-flex items-center px-4 py-2 bg-slate-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-slate-500">
                    <i class="bi bi-download mr-1"></i> iCal
                </a>
                <a href="{{ route('reminders.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500">
                    {{ __('Add') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8" x-data="{
        shareModal: false,
        shareUrl: ''
    }" @keydown.escape="shareModal = false">
        <script>
            window.__shareReminder = async function(reminderId) {
                console.log('🔄 Starting share for reminder:', reminderId);
                const locale = '{{ app()->getLocale() }}';
                const url = `/${locale}/app/reminders/${reminderId}/share`;
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

                console.log('📍 URL:', url);
                console.log('🔐 Token:', token ? 'Present' : 'Missing');

                if (!token) {
                    alert('CSRF token not found');
                    return;
                }

                try {
                    console.log('📤 Sending fetch request...');
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-Token': token,
                            'Accept': 'application/json',
                        },
                    });

                    console.log('📥 Response status:', response.status);

                    if (!response.ok) {
                        const errorText = await response.text();
                        console.error('❌ HTTP error response:', errorText);
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }

                    const data = await response.json();
                    console.log('✅ Share response:', data);

                    if (data.success) {
                        // Update Alpine component - try multiple methods
                        const el = document.querySelector('[x-data*="shareModal"]');
                        console.log('🎯 Found element:', !!el);

                        if (el && el.__x && el.__x.$data) {
                            console.log('🔧 Updating Alpine data...');
                            el.__x.$data.shareUrl = data.share_url;
                            el.__x.$data.shareModal = true;
                            console.log('✨ Modal should be open now');
                        } else {
                            console.warn('⚠️ Alpine component not found, trying alternative method...');
                            // Fallback: manually show a modal or alert
                            const shareUrl = data.share_url;
                            const message = '{{ __('Share link') }}: ' + shareUrl + '\n\n{{ __('Copy the link above to share this reminder') }}';
                            prompt(message, shareUrl);
                        }
                    } else {
                        alert('{{ __('Failed to share reminder') }}: ' + (data.message || ''));
                    }
                } catch (error) {
                    console.error('❌ Share error:', error);
                    alert('{{ __('Failed to share reminder') }}: ' + error.message);
                }
            };
        </script>
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-white shadow-sm sm:rounded-lg border border-gray-100">
                    <div class="p-6 text-gray-900 space-y-4">
                        <div class="flex items-center justify-between">
                            <h3 class="font-semibold text-gray-900">{{ __('Active') }}</h3>
                            <a href="{{ route('reminders.create') }}" class="inline-flex items-center px-3 py-2 text-xs font-semibold rounded-md bg-indigo-50 text-indigo-700 border border-indigo-200 hover:bg-indigo-100">
                                + {{ __('app.actions.add') }}
                            </a>
                        </div>
                        <table class="w-full text-sm">
                            <thead class="text-gray-500 border-b">
                                <tr>
                                    <th class="py-2 text-left">{{ __('Title') }}</th>
                                    <th class="py-2 text-left">{{ __('Category') }}</th>
                                    <th class="py-2 text-left">{{ __('Due date') }}</th>
                                    <th class="py-2 text-right">{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($reminders as $reminder)
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="py-3 font-semibold text-gray-900">
                                            {{ $reminder->title }}
                                            <div class="text-xs text-gray-500">{{ $reminder->recurrence_type !== 'none' ? __('app.recurrence.'.$reminder->recurrence_type) : __('app.one_time') }}</div>
                                        </td>
                                        <td class="py-3 text-gray-600">{{ optional($reminder->category->translations->first())->name ?? $reminder->category?->slug }}</td>
                                        <td class="py-3 text-gray-600">{{ $reminder->due_date->format('d M Y') }}</td>
                                        <td class="py-3 text-right space-x-2">
                                            <a href="{{ route('reminders.edit', $reminder) }}" class="text-indigo-600 hover:underline">{{ __('Edit') }}</a>
                                            <button type="button" onclick="window.__shareReminder({{ $reminder->id }})" class="text-blue-600 hover:underline cursor-pointer">{{ __('Share') }}</button>
                                            <form action="{{ route('reminders.complete', $reminder) }}" method="POST" class="inline-block" onsubmit="return confirm('{{ __('Mark as done?') }}');">
                                                @csrf
                                                <button class="text-green-600 hover:underline">{{ __('Done') }}</button>
                                            </form>
                                            <form action="{{ route('reminders.duplicate', $reminder) }}" method="POST" class="inline-block">
                                                @csrf
                                                <button class="text-gray-700 hover:underline">{{ __('Duplicate') }}</button>
                                            </form>
                                            <form action="{{ route('reminders.destroy', $reminder) }}" method="POST" class="inline-block" onsubmit="return confirm('{{ __('Delete reminder?') }}');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="text-red-600 hover:underline">{{ __('Delete') }}</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="py-3 text-gray-500" colspan="4">{{ __('No reminders yet.') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        <div class="mt-4">
                            {{ $reminders->links() }}
                        </div>
                    </div>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg border border-gray-100">
                    <div class="p-6 text-gray-900">
                        <h3 class="font-semibold text-gray-900 mb-3">{{ __('Recently completed') }}</h3>
                        <div class="space-y-3">
                            @forelse($resolvedReminders as $reminder)
                                <div class="border border-gray-100 rounded-md p-3 hover:bg-gray-50">
                                    <p class="font-semibold text-gray-900">{{ $reminder->title }}</p>
                                    <p class="text-xs text-gray-500">{{ $reminder->completed_at?->format('d M Y') }}</p>
                                    <div class="mt-2 flex gap-2">
                                        <form action="{{ route('reminders.reactivate', $reminder) }}" method="POST">
                                            @csrf
                                            <button class="text-indigo-600 text-xs hover:underline">{{ __('Reactivate') }}</button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500">{{ __('Nothing completed yet.') }}</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Share Modal -->
        <template x-if="shareModal">
            <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <!-- Backdrop -->
                <div class="fixed inset-0 bg-black bg-opacity-50" @click="shareModal = false"></div>

                <!-- Modal -->
                <div class="relative bg-white rounded-xl shadow-2xl w-full max-w-md">
                    <!-- Header -->
                    <div class="bg-gradient-to-r from-indigo-600 to-blue-600 px-6 py-6">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 bg-white bg-opacity-20 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <i class="bi bi-link-45deg text-white text-lg"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-white">{{ __('Share Reminder') }}</h3>
                                    <p class="text-indigo-100 text-sm">{{ __('Create a shareable link') }}</p>
                                </div>
                            </div>
                            <button @click="shareModal = false" type="button" class="text-white hover:bg-white hover:bg-opacity-20 rounded-lg p-1.5 transition flex-shrink-0">
                                <i class="bi bi-x text-2xl"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="px-6 py-6 space-y-5">
                        <!-- Info message -->
                        <p class="text-sm text-gray-600 flex items-start gap-2">
                            <i class="bi bi-info-circle text-blue-500 flex-shrink-0 mt-0.5"></i>
                            <span>{{ __('Anyone with this link can view the reminder') }}</span>
                        </p>

                        <!-- Link Copy Section -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('Share Link') }}</label>
                            <div class="flex gap-2">
                                <input
                                    type="text"
                                    x-model="shareUrl"
                                    readonly
                                    class="flex-1 px-4 py-2.5 border border-gray-300 rounded-lg bg-gray-50 text-gray-900 text-sm font-mono cursor-pointer hover:bg-gray-100"
                                    @click="$event.target.select()"
                                >
                                <button
                                    type="button"
                                    @click="navigator.clipboard.writeText(shareUrl)"
                                    class="px-4 py-2.5 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 flex items-center gap-2 whitespace-nowrap"
                                >
                                    <i class="bi bi-clipboard"></i>
                                    <span>{{ __('Copy') }}</span>
                                </button>
                            </div>
                        </div>

                        <!-- Features -->
                        <div class="bg-blue-50 rounded-lg p-4 border border-blue-100">
                            <p class="text-xs font-semibold text-blue-900 mb-2 uppercase tracking-wide">{{ __('Features') }}</p>
                            <ul class="text-xs text-blue-800 space-y-1.5">
                                <li class="flex items-center gap-2">
                                    <i class="bi bi-eye text-blue-600"></i>
                                    {{ __('Read-only access') }}
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="bi bi-globe text-blue-600"></i>
                                    {{ __('No account needed') }}
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="bi bi-shield-check text-blue-600"></i>
                                    {{ __('Secure token-based link') }}
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="bg-gray-50 px-6 py-4 flex justify-end border-t border-gray-100">
                        <button
                            type="button"
                            @click="shareModal = false"
                            class="px-4 py-2 text-gray-700 font-medium hover:bg-gray-100 rounded-lg transition"
                        >
                            {{ __('Close') }}
                        </button>
                    </div>
                </div>
            </div>
        </template>
    </div>
</x-app-layout>
