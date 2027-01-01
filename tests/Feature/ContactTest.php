<?php

namespace Tests\Feature;

use App\Mail\ContactMessage;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Tests\TestCase;

class ContactTest extends TestCase
{
    private function submission(): array
    {
        return [
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'phone' => '1234567890',
            'message' => 'Please contact me about a fiber installation.',
        ];
    }

    public function test_site_pages_and_assets_are_available(): void
    {
        $this->get('/')->assertOk()->assertSee('Welcome!');
        $this->get('/unknown')->assertOk()->assertSee('Welcome!');
        $this->get('/about-us')->assertOk()->assertSee('The Owners');
        $this->get('/contact-us')->assertOk()
            ->assertSee('Send us a Message')
            ->assertSee('name="_token"', false)
            ->assertSee('data-constraints="@Required @JustLetters"', false)
            ->assertSee('action="/contact-us"', false);
        $this->assertFileExists(public_path('assets/css/style.css'));
    }

    public function test_valid_contact_submission_sends_email(): void
    {
        Mail::fake();

        $this->postJson('/contact-us', $this->submission())
            ->assertOk()
            ->assertJson(['status' => 1, 'message' => 'Thank you for contacting us!']);

        Mail::assertSent(ContactMessage::class, function (ContactMessage $mail) {
            return $mail->hasTo(config('services.contact.recipient'))
                && $mail->contact === $this->submission()
                && $mail->envelope()->replyTo[0]->address === 'jane@example.com';
        });
    }

    public function test_phone_is_optional(): void
    {
        Mail::fake();
        $submission = $this->submission();
        unset($submission['phone']);

        $this->postJson('/contact-us', $submission)->assertOk();
        Mail::assertSent(ContactMessage::class);
    }

    public function test_contact_email_contains_submission(): void
    {
        $mail = new ContactMessage($this->submission());

        $mail->assertSeeInText('Jane Smith');
        $mail->assertSeeInText('jane@example.com');
        $mail->assertSeeInText('1234567890');
        $mail->assertSeeInText('Please contact me about a fiber installation.');
    }

    public function test_invalid_submission_is_rejected_without_sending(): void
    {
        Mail::fake();

        $this->postJson('/contact-us', [
            'name' => 'A',
            'email' => 'invalid',
            'phone' => '123',
            'message' => 'Too short',
        ])->assertUnprocessable()->assertJsonValidationErrors(['name', 'email', 'phone', 'message']);

        Mail::assertNothingSent();
    }

    public function test_failed_mail_delivery_does_not_report_success(): void
    {
        Mail::shouldReceive('to')->once()->andThrow(new RuntimeException('Mail server unavailable'));

        $this->postJson('/contact-us', $this->submission())->assertStatus(500);
    }

    public function test_contact_submissions_are_rate_limited(): void
    {
        Mail::fake();

        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/contact-us', $this->submission())->assertOk();
        }

        $this->postJson('/contact-us', $this->submission())->assertTooManyRequests();
        Mail::assertSent(ContactMessage::class, 5);
    }
}
