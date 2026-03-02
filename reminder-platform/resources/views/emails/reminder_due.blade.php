@component('mail::message')
@php
    $dateLabel = __('emails.due_date', ['date' => $reminder->due_date?->format('d M Y')], $locale ?? app()->getLocale());
@endphp

# {{ $reminder->title }}

{{ $reason }}  
{{ $dateLabel }}

@if($reminder->description)
**{{ __('emails.description', locale: $locale ?? app()->getLocale()) }}**

{{ $reminder->description }}
@endif

@component('mail::button', ['url' => config('app.url').'/app/reminders'])
{{ __('emails.open_app', locale: $locale ?? app()->getLocale()) }}
@endcomponent

Multumim,<br>
{{ config('app.name') }}
@endcomponent
