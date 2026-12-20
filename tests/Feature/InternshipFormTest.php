<?php

namespace Tests\Feature;

use App\Mail\InternInterestSubmitted;
use App\Models\InternInterest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class InternshipFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_interest_is_saved_and_emailed(): void
    {
        Mail::fake();

        $this->post(route('internship.store'), [
            'name' => 'Maya Brooks',
            'email' => 'maya@example.com',
            'school' => 'VCU',
            'link' => 'https://www.linkedin.com/in/example',
            'areas' => ['Data, dashboards & apps', 'Starting my own business'],
            'availability' => 'Summer',
            'about' => 'I want to build a tutoring app.',
        ])->assertRedirect(route('internship').'#connect')->assertSessionHas('status');

        $interest = InternInterest::firstOrFail();
        $this->assertSame(['Data, dashboards & apps', 'Starting my own business'], $interest->areas);
        Mail::assertSent(InternInterestSubmitted::class);
    }

    public function test_links_and_areas_are_validated(): void
    {
        $this->post(route('internship.store'), [
            'name' => 'Maya Brooks',
            'email' => 'maya@example.com',
            'link' => 'not a link',
            'areas' => ['Astronaut'],
            'about' => 'Hello',
        ])->assertSessionHasErrors(['link', 'areas.0']);
    }
}
