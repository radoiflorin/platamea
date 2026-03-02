@extends('layouts.public')

@section('content')
    <section class="bg-slate-950">
        <div class="max-w-3xl mx-auto px-4 py-16 space-y-6">
            <div class="space-y-2">
                <p class="text-sm text-cyan-200 font-semibold uppercase">{{ __('public.nav.contact') }}</p>
                <h1 class="text-3xl font-semibold text-white">{{ __('public.contact_title') }}</h1>
                <p class="text-slate-300">{{ __('public.cta_block_subtitle') }}</p>
            </div>
            <form method="POST" action="{{ route('contact.submit', ['locale' => app()->getLocale()]) }}" class="p-6 rounded-xl border border-slate-800 bg-slate-900/60 space-y-4">
                @csrf
                <input type="text" name="hp" value="" class="hidden" aria-hidden="true">
                <div class="grid md:grid-cols-2 gap-4">
                    <input type="text" name="name" placeholder="Nume" value="{{ old('name') }}" class="w-full px-4 py-3 rounded-lg bg-slate-950 border border-slate-800 text-slate-100 placeholder-slate-500" required>
                    <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" class="w-full px-4 py-3 rounded-lg bg-slate-950 border border-slate-800 text-slate-100 placeholder-slate-500" required>
                </div>
                <textarea rows="5" name="message" placeholder="Mesaj" class="w-full px-4 py-3 rounded-lg bg-slate-950 border border-slate-800 text-slate-100 placeholder-slate-500" required>{{ old('message') }}</textarea>
                <button class="px-6 py-3 rounded-lg bg-cyan-400 text-slate-950 font-semibold hover:bg-cyan-300 w-full md:w-auto">
                    {{ __('public.contact_cta') }}
                </button>
            </form>
        </div>
    </section>
@endsection
