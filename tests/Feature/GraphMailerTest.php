<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GraphMailerTest extends TestCase
{
    use RefreshDatabase;

    private const SEND_URL = 'https://graph.microsoft.com/v1.0/users/hello%40thesmithcollab.com/sendMail';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'mail.default' => 'graph',
            'mail.from.address' => 'hello@thesmithcollab.com',
            'services.microsoft.tenant_id' => 'test-tenant',
            'services.microsoft.client_id' => 'test-client',
            'services.microsoft.client_secret' => 'test-secret',
            'services.microsoft.mailbox' => 'hello@thesmithcollab.com',
            'site.inbox' => 'hello@thesmithcollab.com',
        ]);

        Http::preventStrayRequests();
        Http::fake([
            'https://login.microsoftonline.com/test-tenant/oauth2/v2.0/token' => Http::response(['access_token' => 'test-token']),
            self::SEND_URL => Http::response('', 202),
        ]);
    }

    public function test_contact_notification_is_delivered_through_graph_with_submitter_reply_to(): void
    {
        $this->post(route('contact.store'), [
            'name' => 'Jordan Ellis',
            'email' => 'jordan@example.com',
            'stage' => 'Early-stage startup',
            'budget' => 'Under $5,000',
            'message' => 'We need an ordering app.',
        ])->assertRedirect(route('contact').'#contact-form');

        $this->assertDatabaseHas('contact_submissions', ['email' => 'jordan@example.com']);
        $this->assertGraphMail('New contact form message from Jordan Ellis', 'jordan@example.com');
    }

    public function test_internship_notification_is_delivered_through_graph_with_submitter_reply_to(): void
    {
        $this->post(route('internship.store'), [
            'name' => 'Maya Brooks',
            'email' => 'maya@example.com',
            'school' => 'VCU',
            'areas' => ['Data, dashboards & apps'],
            'availability' => 'Summer',
            'about' => 'I want to build a tutoring app.',
        ])->assertRedirect(route('internship').'#connect');

        $this->assertDatabaseHas('intern_interests', ['email' => 'maya@example.com']);
        $this->assertGraphMail('New internship interest from Maya Brooks', 'maya@example.com');
    }

    private function assertGraphMail(string $subject, string $replyTo): void
    {
        Http::assertSentCount(2);
        Http::assertSent(function (Request $request) use ($subject, $replyTo) {
            if ($request->url() !== self::SEND_URL) {
                return false;
            }

            $mime = base64_decode($request->body(), true);

            return $mime !== false
                && $request->hasHeader('Authorization', 'Bearer test-token')
                && $request->hasHeader('Content-Type', 'text/plain')
                && str_contains($mime, 'Subject: '.$subject)
                && preg_match('/^From: .*hello@thesmithcollab\\.com/im', $mime)
                && preg_match('/^To: .*hello@thesmithcollab\\.com/im', $mime)
                && preg_match('/^Reply-To: .*'.preg_quote($replyTo, '/').'/im', $mime);
        });
    }
}
