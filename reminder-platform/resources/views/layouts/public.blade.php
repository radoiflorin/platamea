@php
    $locale = app()->getLocale();
    $otherLocale = $locale === 'ro' ? 'en' : 'ro';
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('public.meta_title') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-slate-950 text-slate-100">
    <div class="min-h-screen flex flex-col">
        <header class="border-b border-slate-800/80 bg-slate-900/60 backdrop-blur">
            <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
                <a href="{{ route('landing', ['locale' => $locale]) }}" class="text-lg font-semibold tracking-tight text-white">
                    Reminder
                </a>
                <nav class="flex items-center gap-6 text-sm font-medium">
                    <a href="{{ route('features', ['locale' => $locale]) }}" class="hover:text-cyan-300">{{ __('public.nav.features') }}</a>
                    <a href="{{ route('pricing', ['locale' => $locale]) }}" class="hover:text-cyan-300">{{ __('public.nav.pricing') }}</a>
                    <a href="{{ route('how-it-works', ['locale' => $locale]) }}" class="hover:text-cyan-300">{{ __('public.nav.how') }}</a>
                    <a href="{{ route('about', ['locale' => $locale]) }}" class="hover:text-cyan-300">{{ __('public.nav.about') }}</a>
                    <a href="{{ route('faq', ['locale' => $locale]) }}" class="hover:text-cyan-300">{{ __('public.nav.faq') }}</a>
                    <a href="{{ route('contact', ['locale' => $locale]) }}" class="hover:text-cyan-300">{{ __('public.nav.contact') }}</a>
                </nav>
                <div class="flex items-center gap-3">
                    <a href="{{ route('login', ['locale' => $locale]) }}" class="text-sm hover:text-cyan-300">{{ __('public.nav.login') }}</a>
                    <a href="{{ route('register', ['locale' => $locale]) }}" class="text-sm px-3 py-2 rounded-md bg-cyan-400 text-slate-950 font-semibold hover:bg-cyan-300">
                        {{ __('public.nav.register') }}
                    </a>
                    @php
                        $currentRoute = \Illuminate\Support\Facades\Route::currentRouteName() ?? 'landing';
                        $routeParams = ['locale' => $otherLocale];
                        // Preserve route parameters for locale-specific routes
                        if ($currentRoute === 'reminders.share.show' && request()->route('token')) {
                            $routeParams['token'] = request()->route('token');
                        }
                    @endphp
                    <a href="{{ route($currentRoute, $routeParams) }}" class="text-xs px-2 py-1 border border-slate-700 rounded-md hover:border-cyan-300 hover:text-cyan-200">
                        {{ strtoupper($otherLocale) }}
                    </a>
                </div>
            </div>
        </header>

        <main class="flex-1">
            <div class="max-w-6xl mx-auto px-4 pt-4">
                @if (session('status'))
                    <div class="mb-4 rounded-lg border border-emerald-300/50 bg-emerald-500/10 text-emerald-100 px-4 py-3 text-sm">
                        {{ session('status') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="mb-4 rounded-lg border border-red-400/50 bg-red-500/10 text-red-100 px-4 py-3 text-sm">
                        <p class="font-semibold">Au aparut erori:</p>
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
            @yield('content')
        </main>

        <footer class="border-t border-slate-800 bg-slate-900/60">
            <div class="max-w-6xl mx-auto px-4 py-6 text-sm text-slate-400 flex justify-between">
                <span>© {{ date('Y') }} Reminder</span>
                <span class="flex gap-4">
                    <a href="{{ route('contact', ['locale' => $locale]) }}" class="hover:text-cyan-300">{{ __('public.contact_title') }}</a>
                    <a href="{{ route('faq', ['locale' => $locale]) }}" class="hover:text-cyan-300">FAQ</a>
                </span>
            </div>
        </footer>
    </div>
</body>
</html>
