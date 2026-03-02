@extends('layouts.public')

@section('content')
    <section class="bg-slate-950">
        <div class="max-w-6xl mx-auto px-4 py-16 space-y-8">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-cyan-200 font-semibold uppercase">{{ __('public.nav.features') }}</p>
                    <h1 class="text-3xl font-semibold text-white">{{ __('public.features_title') }}</h1>
                </div>
                <a href="{{ route('register', ['locale' => app()->getLocale()]) }}" class="px-4 py-2 rounded-lg bg-cyan-400 text-slate-950 font-semibold hover:bg-cyan-300">
                    {{ __('public.hero_cta_primary') }}
                </a>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                @foreach(__('public.features') as $feature)
                    <div class="p-6 rounded-xl border border-slate-800 bg-slate-900/60">
                        <h2 class="text-xl font-semibold text-white">{{ $feature['title'] }}</h2>
                        <p class="text-sm text-slate-300 mt-2">{{ $feature['desc'] }}</p>
                    </div>
                @endforeach
            </div>

            <div class="rounded-xl border border-cyan-300/30 bg-cyan-400/10 p-6">
                <h2 class="text-xl font-semibold text-white mb-3">{{ __('public.how_title') }}</h2>
                <ol class="list-decimal list-inside space-y-2 text-slate-200">
                    <li>{{ __('public.how_steps.create') }}</li>
                    <li>{{ __('public.how_steps.pick_template') }}</li>
                    <li>{{ __('public.how_steps.schedule') }}</li>
                    <li>{{ __('public.how_steps.relax') }}</li>
                </ol>
            </div>
        </div>
    </section>
@endsection
