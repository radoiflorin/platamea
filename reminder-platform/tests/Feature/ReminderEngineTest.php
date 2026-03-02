<?php

namespace Tests\Feature;

use App\Mail\ReminderDueMail;
use App\Models\Reminder;
use App\Models\ReminderCategory;
use App\Models\ReminderCategoryTranslation;
use App\Models\ReminderNotification;
use App\Models\User;
use App\Services\ReminderEngine;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;
use Carbon\Carbon;

class ReminderEngineTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2025-01-01');
    }

    public function test_it_queues_due_reminders_and_updates_next_date(): void
    {
        Mail::fake();
        $user = User::factory()->create(['timezone' => 'UTC']);
        $category = $this->category();

        $reminder = Reminder::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'title' => 'Due today',
            'description' => null,
            'due_date' => '2025-01-01',
            'recurrence_type' => 'daily',
            'recurrence_interval' => 1,
            'notify_before_days' => 0,
            'notification_channel' => 'email',
            'timezone' => 'UTC',
            'is_active' => true,
        ]);

        $engine = new ReminderEngine();
        $count = $engine->sendDueReminders();

        $this->assertEquals(1, $count);
        Mail::assertQueued(ReminderDueMail::class);
        $this->assertDatabaseHas('reminder_notifications', [
            'reminder_id' => $reminder->id,
            'status' => 'sent',
        ]);

        $reminder->refresh();
        $this->assertEquals('2025-01-02', $reminder->due_date->toDateString());
        $this->assertNotNull($reminder->last_notified_at);
    }

    protected function category(): ReminderCategory
    {
        $cat = ReminderCategory::create(['slug' => 'test', 'icon' => null, 'is_system' => true]);
        ReminderCategoryTranslation::create(['category_id' => $cat->id, 'locale' => 'ro', 'name' => 'Test']);
        ReminderCategoryTranslation::create(['category_id' => $cat->id, 'locale' => 'en', 'name' => 'Test']);

        return $cat;
    }
}
