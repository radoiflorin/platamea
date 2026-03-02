<nav class="text-sm text-gray-500 mb-4" aria-label="Breadcrumb">
    <ol class="list-reset flex items-center gap-2">
        <li>
            <a href="{{ route('dashboard') }}" class="hover:text-indigo-600">{{ __('app.menu.dashboard') }}</a>
        </li>
        @foreach($links as $link)
            <li class="text-gray-400">/</li>
            @if(isset($link['url']))
                <li><a href="{{ $link['url'] }}" class="hover:text-indigo-600">{{ $link['label'] }}</a></li>
            @else
                <li class="text-gray-800 font-semibold">{{ $link['label'] }}</li>
            @endif
        @endforeach
    </ol>
</nav>
