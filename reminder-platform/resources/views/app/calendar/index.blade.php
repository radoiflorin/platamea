<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('app.menu.calendar') }} {{ $current->format('F Y') }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('calendar', ['month' => $current->copy()->subMonth()->toDateString()]) }}" class="text-sm text-indigo-600">« {{ __('app.calendar.prev') }}</a>
                <a href="{{ route('calendar', ['month' => $current->copy()->addMonth()->toDateString()]) }}" class="text-sm text-indigo-600">{{ __('app.calendar.next') }} »</a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="grid grid-cols-7 gap-2 text-center text-xs font-semibold text-gray-500 mb-3">
                    @foreach(['L', 'Ma', 'Mi', 'J', 'V', 'S', 'D'] as $day)
                        <div>{{ $day }}</div>
                    @endforeach
                </div>
                @php
                    $cursor = $start->copy();
                @endphp
                <div class="grid grid-cols-7 gap-2">
                    @while($cursor->lessThanOrEqualTo($end))
                        @php
                            $dayKey = $cursor->format('Y-m-d');
                            $items = $reminders->get($dayKey);
                            $isCurrentMonth = $cursor->month === $current->month;
                        @endphp
                        <div class="border rounded-md p-2 min-h-[90px] {{ $isCurrentMonth ? 'border-gray-200 bg-white' : 'border-gray-100 bg-gray-50' }}">
                            <div class="text-xs text-gray-500 flex justify-between">
                                <span>{{ $cursor->format('d') }}</span>
                            </div>
                            @if($items)
                                <div class="mt-2 space-y-1">
                                    @foreach($items as $item)
                                        <div class="text-[11px] text-gray-800 truncate">
                                            {{ $item->title }}
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        @php $cursor->addDay(); @endphp
                    @endwhile
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
