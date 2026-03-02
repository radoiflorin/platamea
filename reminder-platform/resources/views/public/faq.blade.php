@extends('layouts.public')

@section('content')
    <section class="bg-slate-950">
        <div class="max-w-4xl mx-auto px-4 py-16 space-y-6">
            <div class="text-center space-y-2">
                <p class="text-sm text-cyan-200 font-semibold uppercase">{{ __('public.nav.faq') }}</p>
                <h1 class="text-3xl font-semibold text-white">{{ __('public.faq_title') }}</h1>
            </div>
            <div class="space-y-4">
                @foreach(__('public.faq') as $item)
                    <div class="p-4 rounded-lg border border-slate-800 bg-slate-900/60">
                        <p class="font-semibold text-white">{{ $item['q'] }}</p>
                        <p class="text-sm text-slate-300 mt-1">{{ $item['a'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
