<?php

namespace Tests\Feature;

use App\Models\Reminder;
use App\Models\ReminderCategory;
use App\Models\ReminderCategoryTranslation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Carbon\Carbon;

class ReminderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2025-01-01');
    }

    public function test_user_can_create_edit_complete_and_duplicate_a_reminder(): void
    {
        $user = User::factory()->create();
        $category = $this->category();

        $this->actingAs($user);

        // Create
        $response = $this->post('/app/reminders', [
            'title' => 'Test reminder',
            'description' => 'Desc',
            'category_id' => $category->id,
            'due_date' => '2025-01-10',
            'recurrence_type' => 'none',
            'recurrence_interval' => null,
            'notify_before_days' => 3,
            'second_notify_before_days' => null,
        ]);

        $response->assertRedirect(route('reminders.index'));
        $reminder = Reminder::first();
        $this->assertNotNull($reminder);
        $this->assertEquals('Test reminder', $reminder->title);

        // Edit
        $response = $this->put("/app/reminders/{$reminder->id}", [
            'title' => 'Updated',
            'description' => 'New desc',
            'category_id' => $category->id,
            'due_date' => '2025-01-11',
            'recurrence_type' => 'monthly',
            'recurrence_interval' => 1,
            'notify_before_days' => 5,
            'second_notify_before_days' => 2,
        ]);
        $response->assertRedirect(route('reminders.index'));
        $reminder->refresh();
        $this->assertEquals('Updated', $reminder->title);
        $this->assertEquals('monthly', $reminder->recurrence_type);

        // Complete
        $this->post("/app/reminders/{$reminder->id}/complete")->assertRedirect(route('reminders.index'));
        $reminder->refresh();
        $this->assertFalse($reminder->is_active);

        // Duplicate
        $this->post("/app/reminders/{$reminder->id}/duplicate")->assertRedirect();
        $this->assertEquals(2, Reminder::count());
    }

    protected function category(): ReminderCategory
    {
        $cat = ReminderCategory::create(['slug' => 'test', 'icon' => null, 'is_system' => true]);
        ReminderCategoryTranslation::create(['category_id' => $cat->id, 'locale' => 'ro', 'name' => 'Test']);
        ReminderCategoryTranslation::create(['category_id' => $cat->id, 'locale' => 'en', 'name' => 'Test']);

        return $cat;
    }
}
