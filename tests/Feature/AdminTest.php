<?php

namespace Tests\Feature;

use App\Models\ContactSubmission;
use App\Models\Conversation;
use App\Models\InternInterest;
use App\Models\Person;
use App\Models\User;
use App\Services\InboxRecorder;
use Firebase\JWT\JWT;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function staff(): User
    {
        return User::factory()->create(['name' => 'Ralston Smith', 'email' => 'r.smith@thesmithcollab.com']);
    }

    private function contactConversation(): Conversation
    {
        $submission = ContactSubmission::create([
            'name' => 'Jordan Ellis', 'email' => 'jordan@example.com', 'organization' => 'Ellis Bakery',
            'stage' => 'Early-stage startup', 'budget' => 'Under $5,000', 'message' => 'We need an ordering app.',
        ]);

        return app(InboxRecorder::class)->contact($submission);
    }

    private function internshipConversation(): Conversation
    {
        $interest = InternInterest::create([
            'name' => 'Maya Chen', 'email' => 'maya@example.edu', 'school' => 'VCU',
            'areas' => ['Design', 'Development'], 'availability' => 'Spring', 'about' => 'I build things.',
        ]);

        return app(InboxRecorder::class)->internship($interest);
    }

    public function test_the_footer_links_to_staff_sign_in(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('aria-label="Staff sign-in"', false)->assertSee('img/crab.webp');
    }

    public function test_only_approved_signed_in_staff_have_a_return_link_on_public_pages(): void
    {
        $this->get(route('home'))->assertOk()->assertDontSee('aria-label="Back to staff inbox"', false);

        $stranger = User::factory()->create(['email' => 'stranger@example.com']);
        $this->actingAs($stranger)->get(route('home'))->assertOk()->assertDontSee('aria-label="Back to staff inbox"', false);

        $this->actingAs($this->staff())->get(route('home'))->assertOk()->assertSee('aria-label="Back to staff inbox"', false)->assertSee('href="'.route('admin.inbox').'"', false);
        $this->get(route('contact'))->assertOk()->assertSee('aria-label="Back to staff inbox"', false);
        $this->post(route('admin.logout'))->assertRedirect();
        $this->get(route('home'))->assertOk()->assertDontSee('aria-label="Back to staff inbox"', false);
    }

    public function test_guests_are_sent_to_sign_in(): void
    {
        $this->get(route('admin.inbox'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.login'))->assertOk()->assertSee('Only approved team members can sign in');
    }

    public function test_an_account_not_on_the_list_is_turned_away(): void
    {
        $stranger = User::factory()->create(['email' => 'someone@thesmithcollab.com']);

        $this->actingAs($stranger)->get(route('admin.inbox'))->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_dev_login_only_works_locally_when_turned_on(): void
    {
        $this->post(route('admin.dev-login'), ['email' => 'r.smith@thesmithcollab.com'])->assertNotFound();

        config(['admin.dev_login' => true]);
        $this->app['env'] = 'local';
        // Outside the testing environment Laravel checks CSRF tokens again; this test is about the dev sign-in, not CSRF.
        $this->withoutMiddleware(PreventRequestForgery::class);

        $this->post(route('admin.dev-login'), ['email' => 'nobody@example.com'])->assertRedirect(route('admin.login'));
        $this->assertGuest();

        $this->post(route('admin.dev-login'), ['email' => 'brooke.ford@thesmithcollab.com'])->assertRedirect(route('admin.inbox'));
        $this->assertAuthenticated();
    }

    private function mockSignedMicrosoftToken(array $overrides = []): void
    {
        config(['services.microsoft.tenant_id' => 'tenant-1', 'services.microsoft.client_id' => 'client', 'services.microsoft.client_secret' => 'secret']);
        $key = openssl_pkey_new(['private_key_bits' => 2048, 'private_key_type' => OPENSSL_KEYTYPE_RSA]);
        openssl_pkey_export($key, $private);
        $details = openssl_pkey_get_details($key);
        $base64url = fn ($value) => rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
        $token = JWT::encode(array_merge([
            'tid' => 'tenant-1', 'oid' => 'oid-123', 'aud' => 'client',
            'iss' => 'https://login.microsoftonline.com/tenant-1/v2.0',
            'nonce' => 'nonce-test', 'iat' => time() - 5, 'nbf' => time() - 5, 'exp' => time() + 300,
        ], $overrides), $private, 'RS256', 'test-key');
        Http::fake([
            'login.microsoftonline.com/*/discovery/v2.0/keys' => Http::response(['keys' => [[
                'kid' => 'test-key', 'kty' => 'RSA', 'use' => 'sig', 'alg' => 'RS256',
                'n' => $base64url($details['rsa']['n']), 'e' => $base64url($details['rsa']['e']),
            ]]]),
            'login.microsoftonline.com/*/oauth2/v2.0/token' => Http::response(['id_token' => $token, 'access_token' => 'token']),
            'graph.microsoft.com/v1.0/me*' => Http::response(['id' => 'oid-123', 'displayName' => 'Brooke Ford', 'mail' => 'Brooke.Ford@thesmithcollab.com']),
        ]);
    }

    public function test_microsoft_callback_signs_in_an_approved_account(): void
    {
        $this->mockSignedMicrosoftToken();

        $this->withSession(['admin.oauth' => ['state' => 'abc', 'verifier' => 'v', 'nonce' => 'nonce-test']])
            ->get(route('admin.auth.callback', ['code' => 'c', 'state' => 'abc']))
            ->assertRedirect(route('admin.inbox'));

        $this->assertDatabaseHas('users', ['email' => 'brooke.ford@thesmithcollab.com', 'microsoft_oid' => 'oid-123']);
    }

    public function test_microsoft_callback_rejects_another_tenant_and_a_bad_state(): void
    {
        $this->mockSignedMicrosoftToken(['tid' => 'other']);

        $this->withSession(['admin.oauth' => ['state' => 'abc', 'verifier' => 'v', 'nonce' => 'nonce-test']])
            ->get(route('admin.auth.callback', ['code' => 'c', 'state' => 'wrong']))
            ->assertRedirect(route('admin.login'));

        $this->withSession(['admin.oauth' => ['state' => 'abc', 'verifier' => 'v', 'nonce' => 'nonce-test']])
            ->get(route('admin.auth.callback', ['code' => 'c', 'state' => 'abc']))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }

    public function test_microsoft_callback_rejects_wrong_audience_nonce_and_expiry(): void
    {
        foreach ([['aud' => 'wrong'], ['nonce' => 'wrong'], ['exp' => time() - 20]] as $overrides) {
            $this->mockSignedMicrosoftToken($overrides);
            $this->withSession(['admin.oauth' => ['state' => 'abc', 'verifier' => 'v', 'nonce' => 'nonce-test']])
                ->get(route('admin.auth.callback', ['code' => 'c', 'state' => 'abc']))
                ->assertRedirect(route('admin.login'));
            $this->assertGuest();
        }
    }

    public function test_form_submissions_land_in_the_inbox(): void
    {
        Mail::fake();

        $this->post(route('contact.store'), [
            'name' => 'Jordan Ellis', 'email' => 'Jordan@Example.com', 'message' => 'We need an ordering app.',
        ])->assertRedirect();

        $conversation = Conversation::first();
        $this->assertSame('contact', $conversation->type);
        $this->assertSame('jordan@example.com', $conversation->person->email);
        $this->assertSame('form', $conversation->messages->first()->channel);

        $this->actingAs($this->staff())->get(route('admin.inbox'))->assertOk()->assertSee('Jordan Ellis')->assertSee('We need an ordering app.');
    }

    public function test_staff_can_reply_from_hello(): void
    {
        Mail::fake();
        $conversation = $this->contactConversation();
        $user = $this->staff();

        $this->actingAs($user)->get(route('admin.conversations.show', $conversation))->assertOk()->assertSee('Reply to Jordan');

        $this->actingAs($user)->post(route('admin.conversations.reply', $conversation), ['body' => 'Hi Jordan, happy to help.'])
            ->assertRedirect()->assertSessionHas('status');

        $conversation->refresh();
        $this->assertSame('replied', $conversation->status);
        $this->assertSame($user->id, $conversation->assigned_to);
        $this->assertDatabaseHas('messages', ['conversation_id' => $conversation->id, 'direction' => 'out', 'from_email' => 'hello@thesmithcollab.com']);
    }

    public function test_replies_go_through_microsoft_graph_when_configured(): void
    {
        config(['services.microsoft.tenant_id' => 't', 'services.microsoft.client_id' => 'c', 'services.microsoft.client_secret' => 's']);
        Http::fake([
            'login.microsoftonline.com/*' => Http::response(['access_token' => 'app']),
            'graph.microsoft.com/v1.0/users/*/messages' => Http::response(['id' => 'draft-1', 'conversationId' => 'conv-1'], 201),
            'graph.microsoft.com/v1.0/users/*/messages/*/send' => Http::response(null, 202),
        ]);
        $conversation = $this->contactConversation();

        $this->actingAs($this->staff())->post(route('admin.conversations.reply', $conversation), ['body' => 'Hello'])->assertSessionHas('status');

        $this->assertSame('conv-1', $conversation->refresh()->graph_conversation_id);
        Http::assertSent(fn ($request) => str_contains($request->url(), '/users/hello%40thesmithcollab.com/messages')
            && ($request['subject'] ?? null) === 'Re: Your message to The Smith Collaborative '.$conversation->tag());
    }

    public function test_notes_status_and_saving_a_person(): void
    {
        $conversation = $this->contactConversation();
        $user = $this->staff();

        $this->actingAs($user)->post(route('admin.conversations.note', $conversation), ['body' => 'Call Thursday.'])->assertSessionHas('status');
        $this->actingAs($user)->patch(route('admin.conversations.update', $conversation), ['status' => 'closed'])->assertSessionHas('status');
        $this->actingAs($user)->post(route('admin.conversations.save-person', $conversation), ['kind' => 'customer'])->assertSessionHas('status');

        $this->assertDatabaseHas('notes', ['conversation_id' => $conversation->id, 'body' => 'Call Thursday.']);
        $this->assertSame('closed', $conversation->refresh()->status);
        $this->assertDatabaseHas('people', ['email' => 'jordan@example.com', 'kind' => 'customer', 'status' => 'lead']);

        $this->actingAs($user)->get(route('admin.people'))->assertOk()->assertSee('Jordan Ellis');
        $this->actingAs($user)->get(route('admin.people.export'))->assertOk()->assertDownload();
    }

    public function test_staff_can_compose_a_new_email_from_people(): void
    {
        config(['services.microsoft.tenant_id' => 't', 'services.microsoft.client_id' => 'c', 'services.microsoft.client_secret' => 's']);
        Http::fake([
            'login.microsoftonline.com/*' => Http::response(['access_token' => 'app']),
            'graph.microsoft.com/v1.0/users/*/messages' => Http::response(['id' => 'draft-new', 'conversationId' => 'thread-new'], 201),
            'graph.microsoft.com/v1.0/users/*/messages/*/send' => Http::response(null, 202),
        ]);
        $original = $this->contactConversation();
        $person = $original->person;
        $person->saveAs('customer');
        $user = $this->staff();

        $this->actingAs($user)->get(route('admin.people'))
            ->assertOk()->assertSee(route('admin.people.compose', $person))->assertSee('Email Jordan Ellis');

        $this->get(route('admin.people.compose', $person))
            ->assertOk()->assertSee('New email')->assertSee('jordan@example.com')->assertSee('hello@thesmithcollab.com');

        $response = $this->post(route('admin.people.send-email', $person), [
            'subject' => 'Project kickoff', 'body' => 'Are you available next week?',
            'email' => 'not-the-recipient@example.com',
        ]);
        $conversation = $person->conversations()->where('type', 'email')->sole();
        $response->assertRedirect(route('admin.conversations.show', $conversation))->assertSessionHas('status');

        $this->assertSame('Project kickoff', $conversation->subject);
        $this->assertSame('replied', $conversation->status);
        $this->assertSame('thread-new', $conversation->graph_conversation_id);
        $this->assertSame($user->id, $conversation->assigned_to);
        $this->assertSame('new', $original->refresh()->status);

        $this->assertDatabaseHas('messages', [
            'conversation_id' => $conversation->id, 'direction' => 'out',
            'body' => 'Are you available next week?', 'from_email' => 'hello@thesmithcollab.com',
        ]);
        Http::assertSent(fn ($request) => ($request['subject'] ?? null) === 'Project kickoff '.$conversation->tag()
            && ($request['toRecipients'][0]['emailAddress']['address'] ?? null) === $person->email
            && str_contains($request->url(), '/users/hello%40thesmithcollab.com/messages'));

        $this->get(route('admin.conversations.show', $conversation))->assertOk()
            ->assertSee('Project kickoff')->assertSee('Are you available next week?');
        $this->get(route('admin.inbox', ['filter' => 'email', 'q' => 'Project kickoff']))
            ->assertOk()->assertSee('Project kickoff');
    }

    public function test_people_email_requires_staff_saved_person_and_valid_message(): void
    {
        Mail::fake();
        $person = $this->contactConversation()->person;
        $this->get(route('admin.people.compose', $person))->assertRedirect(route('admin.login'));
        $this->post(route('admin.people.send-email', $person), ['subject' => 'Hello', 'body' => 'Hello'])
            ->assertRedirect(route('admin.login'));

        $this->actingAs($this->staff())->get(route('admin.people.compose', $person))->assertNotFound();
        $this->post(route('admin.people.send-email', $person), ['subject' => 'Hello', 'body' => 'Hello'])->assertNotFound();

        $person->saveAs('customer');
        $this->from(route('admin.people.compose', $person))->post(route('admin.people.send-email', $person), [
            'subject' => '', 'body' => '',
        ])->assertSessionHasErrors(['subject', 'body']);
        $this->post(route('admin.people.send-email', $person), [
            'subject' => "Hello\r\nBcc: somebody@example.com", 'body' => 'Hello',
        ])->assertSessionHasErrors('subject');
        $this->assertDatabaseCount('conversations', 1);
    }

    public function test_a_failed_new_email_does_not_leave_an_empty_conversation(): void
    {
        config(['services.microsoft.tenant_id' => 't', 'services.microsoft.client_id' => 'c', 'services.microsoft.client_secret' => 's']);
        Http::fake([
            'login.microsoftonline.com/*' => Http::response(['access_token' => 'app']),
            'graph.microsoft.com/*' => Http::response([], 503),
        ]);
        $person = $this->contactConversation()->person;
        $person->saveAs('customer');

        $this->actingAs($this->staff())->post(route('admin.people.send-email', $person), [
            'subject' => 'Follow-up', 'body' => 'Hello',
        ])->assertRedirect(route('admin.people.compose', $person))->assertSessionHas('error');

        $this->assertDatabaseCount('conversations', 1);
        $this->assertDatabaseCount('messages', 1);
    }

    public function test_hiring_an_applicant_saves_them_as_a_current_intern(): void
    {
        $conversation = $this->internshipConversation();

        $this->actingAs($this->staff())->patch(route('admin.conversations.update', $conversation), ['stage' => 'hired'])->assertSessionHas('status');

        $person = Person::where('email', 'maya@example.edu')->first();
        $this->assertSame('intern', $person->kind);
        $this->assertSame('current_intern', $person->status);
    }

    public function test_sync_brings_replies_into_their_conversation(): void
    {
        config(['services.microsoft.tenant_id' => 't', 'services.microsoft.client_id' => 'c', 'services.microsoft.client_secret' => 's']);
        $conversation = $this->contactConversation();
        Http::fake([
            'login.microsoftonline.com/*' => Http::response(['access_token' => 'app']),
            'graph.microsoft.com/*' => Http::response(['value' => [
                ['id' => 'm1', 'conversationId' => 'x', 'subject' => 'Re: Your message '.$conversation->tag(), 'receivedDateTime' => now()->toIso8601String(),
                    'from' => ['emailAddress' => ['address' => 'jordan@example.com', 'name' => 'Jordan Ellis']], 'uniqueBody' => ['content' => 'Thursday works!']],
                ['id' => 'm2', 'conversationId' => 'y', 'subject' => 'Unrelated', 'receivedDateTime' => now()->toIso8601String(),
                    'from' => ['emailAddress' => ['address' => 'news@example.com']], 'uniqueBody' => ['content' => 'Newsletter']],
            ]]),
        ]);

        $this->artisan('admin:sync-mail')->assertSuccessful();
        $this->artisan('admin:sync-mail')->assertSuccessful();

        $this->assertSame(1, $conversation->messages()->where('body', 'Thursday works!')->count());
        $this->assertSame('waiting_on_us', $conversation->refresh()->status);
        $this->assertDatabaseMissing('messages', ['graph_message_id' => 'm2']);
    }
}
