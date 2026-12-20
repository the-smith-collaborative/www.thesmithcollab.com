<?php

namespace Tests\Feature;

use App\Mail\ContactSubmitted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    private function valid(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Jordan Ellis',
            'email' => 'jordan@example.com',
            'organization' => 'Ellis Bakery',
            'stage' => 'Early-stage startup',
            'budget' => 'Under $5,000',
            'message' => 'We need an ordering app.',
        ], $overrides);
    }

    public function test_a_submission_is_saved_and_emailed(): void
    {
        Mail::fake();

        $this->post(route('contact.store'), $this->valid())
            ->assertRedirect(route('contact').'#contact-form')
            ->assertSessionHas('status');

        $this->assertDatabaseHas('contact_submissions', ['email' => 'jordan@example.com', 'stage' => 'Early-stage startup']);
        Mail::assertSent(ContactSubmitted::class, fn ($mail) => $mail->hasTo(config('site.inbox')));
    }

    public function test_required_fields_are_checked(): void
    {
        Mail::fake();

        $this->post(route('contact.store'), $this->valid(['name' => '', 'email' => 'not-an-email', 'message' => '']))
            ->assertSessionHasErrors(['name', 'email', 'message']);

        $this->assertDatabaseCount('contact_submissions', 0);
        Mail::assertNothingSent();
    }

    public function test_choices_must_come_from_the_list(): void
    {
        $this->post(route('contact.store'), $this->valid(['budget' => 'A million dollars']))
            ->assertSessionHasErrors('budget');
    }

    public function test_the_honeypot_blocks_bots(): void
    {
        Mail::fake();

        $this->post(route('contact.store'), $this->valid(['website' => 'http://spam.example']))
            ->assertSessionHasErrors('website');

        $this->assertDatabaseCount('contact_submissions', 0);
    }
}
