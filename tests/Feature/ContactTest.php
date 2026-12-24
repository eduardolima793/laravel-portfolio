<?php

namespace Tests\Feature;

use App\Mail\ContactReceived;
use App\Models\ContactMessage;
use App\Services\NotifyContact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    private array $data = ['name' => 'Example', 'email' => 'visitor@example.test', 'subject' => 'Question', 'message' => 'Example message', 'privacy' => '1'];

    public function test_submission_persists_and_sends_a_notice_without_visitor_details(): void
    {
        config(['mail.contact_recipient' => 'recipient@example.test']);
        Mail::fake();
        $this->post('/pt/contact', $this->data)->assertRedirect('/pt/contact')->assertSessionHas('received');
        $this->assertDatabaseHas('contact_messages', ['notification_status' => 'sent']);
        Mail::assertSent(ContactReceived::class, function (ContactReceived $mail): bool {
            $mail->assertSeeInText('/admin/contact-messages')
                ->assertDontSeeInText($this->data['message'])
                ->assertDontSeeInText($this->data['email']);

            return $mail->hasTo('recipient@example.test') && $mail->envelope()->replyTo === [];
        });
    }

    public function test_abuse_and_localisation(): void
    {
        $this->from('/pt/contact')->post('/pt/contact', [])->assertSessionHasErrors(['privacy', 'name' => 'Este campo é obrigatório.']);
        $this->post('/en/contact', ['website' => 'spam'] + $this->data)->assertSessionHasErrors('website');
        $this->post('/en/contact', ['email' => 'bad', 'subject' => '<b>', 'message' => str_repeat('a', 5001)] + $this->data)->assertSessionHasErrors(['email', 'subject', 'message']);
        $this->assertDatabaseCount('contact_messages', 0);
        $this->post('/en/contact', $this->data)->assertSessionHas('received');
        $this->post('/en/contact', $this->data)->assertSessionHas('received');
        $this->post('/pt/contact', $this->data)->assertStatus(429)->assertSee('Demasiadas tentativas');
        $this->assertDatabaseCount('contact_messages', 2);
    }

    public function test_smtp_failure_does_not_lose_the_message_and_retry_is_idempotent(): void
    {
        config(['mail.contact_recipient' => 'recipient@example.test']);
        $manager = Mail::getFacadeRoot();
        Mail::shouldReceive('to')->once()->andThrow(new \RuntimeException('Simulated failure'));
        $this->post('/en/contact', $this->data)->assertSessionHas('received');
        $message = ContactMessage::sole();
        $this->assertSame('failed', $message->notification_status);
        $this->assertSame($this->data['message'], $message->message);
        Mail::swap($manager);
        Mail::fake();
        app(NotifyContact::class)->send($message);
        app(NotifyContact::class)->send($message);
        Mail::assertSent(ContactReceived::class, 1);
        $this->assertNotNull($message->refresh()->notified_at);

        config(['mail.contact_recipient' => null]);
        app(NotifyContact::class)->send($message);
        $this->assertSame('sent', $message->refresh()->notification_status);
        Mail::assertSent(ContactReceived::class, 1);
    }
}
