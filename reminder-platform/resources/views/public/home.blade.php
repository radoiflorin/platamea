@extends('layouts.public')

@section('content')
    <section class="bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950">
        <div class="max-w-6xl mx-auto px-4 py-16 lg:py-24 grid lg:grid-cols-2 gap-12 items-center">
            <div class="space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-cyan-300/30 text-xs text-cyan-200 bg-cyan-300/10">
                    <span>RO/EN</span>
                    <span class="h-1 w-1 rounded-full bg-cyan-300"></span>
                    <span>{{ __('public.pillars.notifications') }}</span>
                </div>
                <h1 class="text-3xl lg:text-5xl font-semibold leading-tight text-white">
                    {{ __('public.hero_title') }}
                </h1>
                <p class="text-lg text-slate-300 max-w-xl">
                    {{ __('public.hero_subtitle') }}
                </p>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('register', ['locale' => app()->getLocale()]) }}" class="px-6 py-3 rounded-lg bg-cyan-400 text-slate-950 font-semibold hover:bg-cyan-300">
                        {{ __('public.hero_cta_primary') }}
                    </a>
                    <a href="{{ route('how-it-works', ['locale' => app()->getLocale()]) }}" class="px-6 py-3 rounded-lg border border-slate-700 text-slate-100 hover:border-cyan-300">
                        {{ __('public.hero_cta_secondary') }}
                    </a>
                </div>
                <div class="grid grid-cols-2 gap-3 text-sm text-slate-300">
                    <div class="flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-cyan-300"></span>
                        {{ __('public.pillars.secure') }}
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-cyan-300"></span>
                        {{ __('public.pillars.multi_device') }}
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-cyan-300"></span>
                        {{ __('public.pillars.templates') }}
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-cyan-300"></span>
                        {{ __('public.pillars.notifications') }}
                    </div>
                </div>
            </div>
            <div class="bg-slate-900/70 border border-slate-800 rounded-2xl p-6 shadow-xl shadow-cyan-500/10">
                <div class="flex items-center justify-between text-sm text-slate-300 border-b border-slate-800 pb-3 mb-3">
                    <span>{{ __('public.features_title') }}</span>
                    <span class="text-cyan-300">{{ __('public.nav.how') }}</span>
                </div>
                <div class="space-y-4">
                    @foreach(__('public.features') as $feature)
                        <div class="flex gap-3">
                            <div class="h-10 w-10 rounded-lg bg-cyan-400/15 border border-cyan-300/30 flex items-center justify-center text-cyan-200">
                                {{ $loop->iteration }}
                            </div>
                            <div>
                                <p class="font-semibold text-white">{{ $feature['title'] }}</p>
                                <p class="text-sm text-slate-400">{{ $feature['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="bg-slate-950">
        <div class="max-w-6xl mx-auto px-4 py-16 space-y-10">
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-semibold text-white">{{ __('public.features_title') }}</h2>
                <a class="text-sm text-cyan-300 hover:underline" href="{{ route('features', ['locale' => app()->getLocale()]) }}">{{ __('public.nav.features') }}</a>
            </div>
            <div class="grid md:grid-cols-2 gap-6">
                @foreach(__('public.features') as $feature)
                    <div class="p-6 rounded-xl border border-slate-800 bg-slate-900/50">
                        <h3 class="text-lg font-semibold text-white">{{ $feature['title'] }}</h3>
                        <p class="text-sm text-slate-300 mt-2">{{ $feature['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-slate-900">
        <div class="max-w-6xl mx-auto px-4 py-16 grid lg:grid-cols-2 gap-8 items-center">
            <div class="space-y-4">
                <h2 class="text-2xl font-semibold text-white">{{ __('public.how_title') }}</h2>
                <ol class="space-y-3 text-slate-300 list-decimal list-inside">
                    <li>{{ __('public.how_steps.create') }}</li>
                    <li>{{ __('public.how_steps.pick_template') }}</li>
                    <li>{{ __('public.how_steps.schedule') }}</li>
                    <li>{{ __('public.how_steps.relax') }}</li>
                </ol>
            </div>
            <div class="rounded-xl border border-cyan-300/30 bg-cyan-400/10 p-6 text-slate-100">
                <p class="text-lg font-semibold mb-3">{{ __('public.pricing_subtitle') }}</p>
                <ul class="space-y-2 text-sm text-slate-200">
                    <li>✔ {{ __('public.pricing_free.items')[0] }}</li>
                    <li>✔ {{ __('public.pricing_free.items')[1] }}</li>
                    <li>✔ {{ __('public.pricing_free.items')[2] }}</li>
                    <li>✔ {{ __('public.pricing_free.items')[3] }}</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="bg-slate-950">
        <div class="max-w-6xl mx-auto px-4 py-16 space-y-8">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-white">{{ __('public.pricing_title') }}</h2>
                    <p class="text-slate-300 text-sm">{{ __('public.pricing_subtitle') }}</p>
                </div>
                <a href="{{ route('pricing', ['locale' => app()->getLocale()]) }}" class="text-sm text-cyan-300 hover:underline">
                    {{ __('public.nav.pricing') }}
                </a>
            </div>
            <div class="grid md:grid-cols-2 gap-6">
                <div class="p-6 border border-cyan-300/30 bg-cyan-400/10 rounded-xl">
                    <p class="text-sm text-cyan-200 font-semibold uppercase">{{ __('public.pricing_free.name') }}</p>
                    <p class="text-3xl font-semibold text-white mt-1">{{ __('public.pricing_free.price') }}</p>
                    <ul class="mt-4 space-y-2 text-slate-100 text-sm">
                        @foreach(__('public.pricing_free.items') as $item)
                            <li>✔ {{ $item }}</li>
                        @endforeach
                    </ul>
                    <a href="{{ route('register', ['locale' => app()->getLocale()]) }}" class="inline-block mt-6 px-5 py-2 rounded-lg bg-cyan-400 text-slate-950 font-semibold hover:bg-cyan-300">
                        {{ __('public.pricing_free.cta') }}
                    </a>
                </div>
                <div class="p-6 border border-slate-800 bg-slate-900/60 rounded-xl">
                    <p class="text-sm text-slate-200 font-semibold uppercase">{{ __('public.pricing_coming.name') }}</p>
                    <p class="text-3xl font-semibold text-white mt-1">{{ __('public.pricing_coming.price') }}</p>
                    <ul class="mt-4 space-y-2 text-slate-100 text-sm">
                        @foreach(__('public.pricing_coming.items') as $item)
                            <li>• {{ $item }}</li>
                        @endforeach
                    </ul>
                    <a href="{{ route('contact', ['locale' => app()->getLocale()]) }}" class="inline-block mt-6 px-5 py-2 rounded-lg border border-slate-700 text-slate-100 hover:border-cyan-300">
                        {{ __('public.pricing_coming.cta') }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-slate-900">
        <div class="max-w-6xl mx-auto px-4 py-16 grid lg:grid-cols-2 gap-8">
            <div>
                <h2 class="text-2xl font-semibold text-white mb-4">{{ __('public.faq_title') }}</h2>
                <div class="space-y-4">
                    @foreach(__('public.faq') as $item)
                        <div class="p-4 rounded-lg border border-slate-800 bg-slate-950/60">
                            <p class="font-semibold text-white">{{ $item['q'] }}</p>
                            <p class="text-sm text-slate-300 mt-1">{{ $item['a'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="rounded-xl border border-cyan-300/30 bg-cyan-400/10 p-6">
                <h3 class="text-xl font-semibold text-white">{{ __('public.cta_block_title') }}</h3>
                <p class="text-slate-200 mt-2">{{ __('public.cta_block_subtitle') }}</p>
                <div class="mt-6 flex gap-3">
                    <a href="{{ route('register', ['locale' => app()->getLocale()]) }}" class="px-5 py-3 rounded-lg bg-cyan-400 text-slate-950 font-semibold hover:bg-cyan-300">
                        {{ __('public.hero_cta_primary') }}
                    </a>
                    <a href="{{ route('contact', ['locale' => app()->getLocale()]) }}" class="px-5 py-3 rounded-lg border border-slate-800 text-slate-100 hover:border-cyan-300">
                        {{ __('public.contact_cta') }}
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
