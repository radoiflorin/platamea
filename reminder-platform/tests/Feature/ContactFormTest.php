<?php

namespace Tests\Feature;

use App\Mail\ContactMessageMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_sends_contact_message_and_uses_honeypot(): void
    {
        Mail::fake();

        $response = $this->post('/ro/contact', [
            'name' => 'Tester',
            'email' => 'test@example.com',
            'message' => 'Salut!',
            'hp' => '',
        ]);

        $response->assertRedirect();
        Mail::assertQueued(ContactMessageMail::class);
    }

    public function test_honeypot_blocks_spam(): void
    {
        Mail::fake();

        $response = $this->from('/ro/contact')->post('/ro/contact', [
            'name' => 'Spam',
            'email' => 'spam@example.com',
            'message' => 'Spam',
            'hp' => 'bot',
        ]);

        $response->assertSessionHasErrors();
        Mail::assertNothingQueued();
    }
}
