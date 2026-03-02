@extends('layouts.public')

@section('content')
    <section class="bg-slate-950">
        <div class="max-w-6xl mx-auto px-4 py-16 space-y-10">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-cyan-200 font-semibold uppercase">{{ __('public.nav.pricing') }}</p>
                    <h1 class="text-3xl font-semibold text-white">{{ __('public.pricing_title') }}</h1>
                    <p class="text-slate-300 text-sm mt-1">{{ __('public.pricing_subtitle') }}</p>
                </div>
                <a href="{{ route('register', ['locale' => app()->getLocale()]) }}" class="px-4 py-2 rounded-lg bg-cyan-400 text-slate-950 font-semibold hover:bg-cyan-300">
                    {{ __('public.hero_cta_primary') }}
                </a>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <div class="p-6 border border-cyan-300/30 bg-cyan-400/10 rounded-xl">
                    <p class="text-sm text-cyan-200 font-semibold uppercase">{{ __('public.pricing_free.name') }}</p>
                    <p class="text-4xl font-semibold text-white mt-1">{{ __('public.pricing_free.price') }}</p>
                    <ul class="mt-4 space-y-2 text-slate-100 text-sm">
                        @foreach(__('public.pricing_free.items') as $item)
                            <li>✔ {{ $item }}</li>
                        @endforeach
                    </ul>
                    <a href="{{ route('register', ['locale' => app()->getLocale()]) }}" class="inline-block mt-6 px-5 py-3 rounded-lg bg-cyan-400 text-slate-950 font-semibold hover:bg-cyan-300">
                        {{ __('public.pricing_free.cta') }}
                    </a>
                </div>
                <div class="p-6 border border-slate-800 bg-slate-900/60 rounded-xl">
                    <p class="text-sm text-slate-200 font-semibold uppercase">{{ __('public.pricing_coming.name') }}</p>
                    <p class="text-4xl font-semibold text-white mt-1">{{ __('public.pricing_coming.price') }}</p>
                    <ul class="mt-4 space-y-2 text-slate-100 text-sm">
                        @foreach(__('public.pricing_coming.items') as $item)
                            <li>• {{ $item }}</li>
                        @endforeach
                    </ul>
                    <a href="{{ route('contact', ['locale' => app()->getLocale()]) }}" class="inline-block mt-6 px-5 py-3 rounded-lg border border-slate-700 text-slate-100 hover:border-cyan-300">
                        {{ __('public.pricing_coming.cta') }}
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
