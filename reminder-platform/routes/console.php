<?php

use App\Services\ReminderEngine;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('reminders:send-due', function (ReminderEngine $engine) {
    $count = $engine->sendDueReminders();

    $this->info("Queued {$count} reminder notifications.");
})->purpose('Trimite notificarile pentru reminderele scadente azi');

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
