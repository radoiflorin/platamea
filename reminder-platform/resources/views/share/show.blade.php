@extends('layouts.public')

@section('content')
<div class="min-h-screen bg-slate-950 text-slate-100 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl w-full">
        <!-- Header -->
        <div class="text-center mb-12">
            <a href="{{ route('landing', ['locale' => app()->getLocale()]) }}" class="inline-flex items-center gap-2 text-slate-100 hover:text-indigo-400 transition">
                <i class="bi bi-bell-fill"></i>
                <span class="font-semibold">{{ config('app.name') }}</span>
            </a>
            <h1 class="text-4xl font-bold mt-6 mb-2">{{ __('Shared Reminder') }}</h1>
            <p class="text-slate-400">{{ __('This reminder has been shared with you') }}</p>
        </div>

        <!-- Reminder Card -->
        <div class="bg-slate-900 border border-slate-800 rounded-lg shadow-xl p-8 mb-8">
            <!-- Category Badge -->
            <div class="mb-6">
                <span class="inline-flex items-center gap-2 px-3 py-1 bg-indigo-900/30 text-indigo-300 rounded-full text-sm border border-indigo-700/30">
                    @if($reminder->category?->icon)
                        <i class="bi bi-{{ $reminder->category->icon }}"></i>
                    @endif
                    {{ $reminder->category?->translations->firstWhere('locale', app()->getLocale())?->name ?? $reminder->category?->slug }}
                </span>
            </div>

            <!-- Title -->
            <h2 class="text-3xl font-bold mb-4 text-slate-100">
                {{ $reminder->title }}
            </h2>

            <!-- Description -->
            @if($reminder->description)
                <p class="text-slate-400 mb-8 whitespace-pre-wrap">
                    {{ $reminder->description }}
                </p>
            @endif

            <!-- Details Grid -->
            <div class="grid md:grid-cols-2 gap-6 mb-8 pt-8 border-t border-slate-800">
                <!-- Due Date -->
                <div>
                    <label class="block text-sm font-semibold text-slate-300 mb-2">
                        {{ __('Due Date') }}
                    </label>
                    <p class="text-xl text-slate-100">
                        {{ $reminder->due_date->format(__('d.m.Y')) }}
                    </p>
                    <p class="text-sm text-slate-500 mt-1">
                        {{ $reminder->due_date->diffForHumans() }}
                    </p>
                </div>

                <!-- Recurrence -->
                <div>
                    <label class="block text-sm font-semibold text-slate-300 mb-2">
                        {{ __('Recurrence') }}
                    </label>
                    <p class="text-xl text-slate-100">
                        @if($reminder->recurrence_type === 'none')
                            {{ __('app.recurrence.none') }}
                        @else
                            {{ __('app.recurrence.'.$reminder->recurrence_type) }}
                            @if($reminder->recurrence_interval)
                                ({{ __('every') }} {{ $reminder->recurrence_interval }} {{ __('times') }})
                            @endif
                        @endif
                    </p>
                </div>

                <!-- Notification Days -->
                <div>
                    <label class="block text-sm font-semibold text-slate-300 mb-2">
                        {{ __('Notify Before') }}
                    </label>
                    <p class="text-xl text-slate-100">
                        {{ $reminder->notify_before_days }} {{ __('days') }}
                    </p>
                </div>

                <!-- Timezone -->
                <div>
                    <label class="block text-sm font-semibold text-slate-300 mb-2">
                        {{ __('Timezone') }}
                    </label>
                    <p class="text-xl text-slate-100">
                        {{ $reminder->timezone ?? 'UTC' }}
                    </p>
                </div>
            </div>

            <!-- Metadata -->
            <div class="text-xs text-slate-500 pt-6 border-t border-slate-800">
                <p>{{ __('Shared on') }} {{ $share->created_at->format(__('d.m.Y H:i')) }}</p>
                @if($share->expires_at)
                    <p>{{ __('Expires on') }} {{ $share->expires_at->format(__('d.m.Y')) }}</p>
                @endif
            </div>
        </div>

        <!-- CTA -->
        <div class="text-center">
            <a href="{{ route('landing', ['locale' => app()->getLocale()]) }}" class="inline-flex items-center gap-2 px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg transition">
                <i class="bi bi-arrow-left"></i>
                {{ __('Back to Home') }}
            </a>
        </div>
    </div>
</div>
@endsection
