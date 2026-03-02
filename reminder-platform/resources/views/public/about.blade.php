@extends('layouts.public')

@section('content')
    <section class="bg-slate-950">
        <div class="max-w-4xl mx-auto px-4 py-16 space-y-6">
            <p class="text-sm text-cyan-200 font-semibold uppercase">{{ __('public.nav.about') }}</p>
            <h1 class="text-3xl font-semibold text-white">Reminder</h1>
            <p class="text-slate-300 text-lg">
                Reminder este o platforma independenta care te ajuta sa gestionezi toate termenele importante: taxe, documente care expira, abonamente, sanatate si business. Focus pe simplitate, multi-limba si notificari automate.
            </p>
            <div class="grid md:grid-cols-2 gap-4 text-sm text-slate-200">
                <div class="p-4 rounded-lg border border-slate-800 bg-slate-900/60">
                    <p class="font-semibold text-white">Misiune</p>
                    <p class="text-slate-300 mt-1">Sa nu mai ratezi niciun termen si sa ai control intr-un singur loc.</p>
                </div>
                <div class="p-4 rounded-lg border border-slate-800 bg-slate-900/60">
                    <p class="font-semibold text-white">Roadmap</p>
                    <p class="text-slate-300 mt-1">API, aplicatii mobile, notificari push/SMS, sincronizare calendar.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
