@extends('layouts.public')

@section('content')
    <section class="bg-slate-950">
        <div class="max-w-4xl mx-auto px-4 py-16 space-y-8">
            <div class="text-center space-y-2">
                <p class="text-sm text-cyan-200 font-semibold uppercase">{{ __('public.nav.how') }}</p>
                <h1 class="text-3xl font-semibold text-white">{{ __('public.how_title') }}</h1>
            </div>
            <div class="space-y-4">
                <div class="p-5 rounded-xl border border-slate-800 bg-slate-900/60">
                    <p class="text-sm text-cyan-200 font-semibold uppercase">01</p>
                    <h2 class="text-xl font-semibold text-white mt-1">{{ __('public.how_steps.create') }}</h2>
                </div>
                <div class="p-5 rounded-xl border border-slate-800 bg-slate-900/60">
                    <p class="text-sm text-cyan-200 font-semibold uppercase">02</p>
                    <h2 class="text-xl font-semibold text-white mt-1">{{ __('public.how_steps.pick_template') }}</h2>
                </div>
                <div class="p-5 rounded-xl border border-slate-800 bg-slate-900/60">
                    <p class="text-sm text-cyan-200 font-semibold uppercase">03</p>
                    <h2 class="text-xl font-semibold text-white mt-1">{{ __('public.how_steps.schedule') }}</h2>
                </div>
                <div class="p-5 rounded-xl border border-slate-800 bg-slate-900/60">
                    <p class="text-sm text-cyan-200 font-semibold uppercase">04</p>
                    <h2 class="text-xl font-semibold text-white mt-1">{{ __('public.how_steps.relax') }}</h2>
                </div>
            </div>
            <div class="text-center">
                <a href="{{ route('register', ['locale' => app()->getLocale()]) }}" class="px-6 py-3 rounded-lg bg-cyan-400 text-slate-950 font-semibold hover:bg-cyan-300">
                    {{ __('public.hero_cta_primary') }}
                </a>
            </div>
        </div>
    </section>
@endsection
