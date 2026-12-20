<?php

namespace Tests\Feature;

use App\Models\ContactSubmission;
use App\Models\Conversation;
use App\Models\MailSyncState;
use App\Models\Program;
use App\Models\User;
use App\Services\InboxRecorder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Tests\TestCase;

class StaffWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['email' => 'r.smith@thesmithcollab.com']);
    }

    private function staff(): User
    {
        config(['admin.allowed_emails' => [...config('admin.allowed_emails'), 'staff@example.com']]);

        return User::factory()->create(['email' => 'staff@example.com']);
    }

    private function contact(?Program $program = null, string $email = 'visitor@example.com', string $name = 'Example Visitor'): Conversation
    {
        $submission = ContactSubmission::create([
            'program_id' => $program?->id ?? 1, 'name' => $name, 'email' => $email, 'message' => 'A private inquiry.',
        ]);

        return app(InboxRecorder::class)->contact($submission);
    }

    public function test_spam_trash_and_restore_are_reversible_and_remove_from_reply_count(): void
    {
        $admin = $this->admin();
        $conversation = $this->contact();
        $conversation->person->saveAs('customer');
        $this->actingAs($admin)->post(route('admin.conversations.note', $conversation), ['body' => 'Private note'])->assertRedirect();

        $this->patch(route('admin.conversations.disposition', $conversation), ['disposition' => 'spam'])->assertRedirect();
        $this->assertSame('spam', $conversation->refresh()->disposition);
        $this->assertSame(0, Conversation::needsReply()->count());
        $this->get(route('admin.inbox'))->assertOk()->assertDontSee('A private inquiry.');
        $this->get(route('admin.inbox', ['filter' => 'spam']))->assertOk()->assertSee('A private inquiry.');
        $this->get(route('admin.people'))->assertOk()->assertSee('Example Visitor')->assertDontSee(route('admin.conversations.show', $conversation));
        $this->get(route('admin.conversations.show', $conversation))->assertOk()->assertSee('Restore to inbox')->assertDontSee('Send reply');
        $this->post(route('admin.conversations.reply', $conversation), ['body' => 'No'])->assertStatus(409);
        $this->patch(route('admin.conversations.update', $conversation), ['status' => 'closed'])->assertStatus(409);
        $this->post(route('admin.conversations.save-person', $conversation), ['kind' => 'intern'])->assertStatus(409);
        $this->assertSame(1, $conversation->events()->count());

        $this->patch(route('admin.conversations.disposition', $conversation), ['disposition' => 'trash'])->assertRedirect();
        $this->get(route('admin.inbox', ['filter' => 'trash']))->assertSee('A private inquiry.');
        $this->patch(route('admin.conversations.disposition', $conversation), ['disposition' => 'active'])->assertRedirect();
        $this->assertSame('active', $conversation->refresh()->disposition);
        $this->assertSame('new', $conversation->status);
        $this->assertSame(1, Conversation::needsReply()->count());
        $this->assertSame(1, $conversation->messages()->count());
        $this->assertSame(1, $conversation->notes()->count());
        $this->assertSame($conversation->id, $conversation->person->latestConversation->id);
        $this->assertSame(3, $conversation->events()->count());
        $this->patch(route('admin.conversations.disposition', $conversation), ['disposition' => 'active'])->assertRedirect();
        $this->assertSame(3, $conversation->events()->count());
    }

    public function test_only_administrator_can_permanently_delete_trashed_conversation_with_typed_confirmation(): void
    {
        $conversation = $this->contact();
        $submission = $conversation->submission;
        $person = $conversation->person;
        $admin = $this->admin();
        $staff = $this->staff();

        $this->actingAs($admin)->delete(route('admin.conversations.destroy', $conversation), ['confirmation' => 'DELETE'])->assertStatus(409);
        $this->patch(route('admin.conversations.disposition', $conversation), ['disposition' => 'trash'])->assertRedirect();
        $this->actingAs($staff)->get(route('admin.conversations.show', $conversation))->assertOk()->assertDontSee('Delete permanently');
        $this->delete(route('admin.conversations.destroy', $conversation), ['confirmation' => 'DELETE'])->assertForbidden();
        $this->actingAs($admin)->from(route('admin.conversations.show', $conversation))
            ->delete(route('admin.conversations.destroy', $conversation), ['confirmation' => 'yes'])->assertSessionHasErrors('confirmation');
        $this->assertDatabaseHas('conversations', ['id' => $conversation->id]);

        Http::fake();
        $this->delete(route('admin.conversations.destroy', $conversation), ['confirmation' => 'DELETE'])->assertRedirect();
        $this->assertDatabaseMissing('conversations', ['id' => $conversation->id]);
        $this->assertDatabaseMissing('contact_submissions', ['id' => $submission->id]);
        $this->assertDatabaseMissing('messages', ['conversation_id' => $conversation->id]);
        $this->assertDatabaseHas('people', ['id' => $person->id]);
        $this->assertDatabaseHas('staff_audits', ['event' => 'conversation_permanently_deleted', 'entity_id' => $conversation->id, 'user_id' => $admin->id]);
        Http::assertNothingSent();
    }

    public function test_program_access_is_enforced_on_inbox_search_counts_people_and_record_actions(): void
    {
        $admin = $this->admin();
        $staff = $this->staff();
        Mail::fake();
        $this->actingAs($admin)->post(route('admin.programs.store'), [
            'name' => 'Capacity Project', 'slug' => 'capacity-project', 'kind' => 'project',
            'contact_enabled' => 1, 'internship_enabled' => 1, 'staff' => [],
        ])->assertRedirect();
        $program = Program::where('slug', 'capacity-project')->sole();
        $this->get(route('admin.programs'))->assertOk()->assertSee('Capacity Project');
        $this->get(route('program.contact', ['program' => $program->slug]))->assertOk()->assertSee('Capacity Project')->assertSee(route('program.contact.store', ['program' => $program->slug]));
        $this->post(route('program.contact.store', ['program' => $program->slug]), ['name' => 'Scoped Visitor', 'email' => 'visitor@example.com', 'message' => 'Restricted program contact'])
            ->assertRedirect(route('program.contact', ['program' => $program->slug]).'#contact-form');

        $this->get(route('program.contact', ['program' => $program->slug]))->assertOk(); // Consume public confirmation in this test browser.
        $restricted = Conversation::where('program_id', $program->id)->sole();
        $general = $this->contact();
        $this->assertNotSame($general->person_id, $restricted->person_id);
        $restricted->person->saveAs('customer');
        $general->person->saveAs('customer');
        $this->actingAs($staff)->get(route('admin.inbox'))->assertOk()->assertSee('Example Visitor')->assertDontSee('Scoped Visitor')->assertDontSee('Capacity Project');
        $this->get(route('admin.inbox', ['q' => 'Restricted program contact']))->assertOk()->assertDontSee('Scoped Visitor');
        $this->get(route('admin.inbox', ['program' => $program->slug]))->assertNotFound();
        $this->get(route('admin.conversations.show', $restricted))->assertNotFound();
        $this->patch(route('admin.conversations.disposition', $restricted), ['disposition' => 'trash'])->assertNotFound();
        $this->post(route('admin.conversations.note', $restricted), ['body' => 'Unauthorized'])->assertNotFound();
        $this->post(route('admin.conversations.reply', $restricted), ['body' => 'Unauthorized'])->assertNotFound();
        $this->get(route('admin.people'))->assertOk()->assertDontSee('Scoped Visitor')->assertSee('Example Visitor');
        $this->get(route('admin.people.compose', $restricted->person))->assertNotFound();
        $this->get(route('admin.people.export'))->assertForbidden();
        $this->get(route('admin.programs'))->assertForbidden();
        $this->get(route('admin.audit'))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.inbox', ['program' => $program->slug]))->assertOk()->assertSee('Scoped Visitor')->assertDontSee('Example Visitor');
        $this->patch(route('admin.programs.update', $program), [
            'name' => $program->name, 'kind' => 'project', 'is_active' => 1, 'contact_enabled' => 1, 'internship_enabled' => 1, 'staff' => [$staff->email],
        ])->assertRedirect();
        $this->actingAs($staff)->get(route('admin.conversations.show', $restricted))->assertOk()->assertSee('Restricted program contact');
        $this->get(route('admin.people.compose', $restricted->person))->assertOk();
        $this->actingAs($admin)->patch(route('admin.programs.update', $program), ['name' => $program->name, 'kind' => 'project'])->assertRedirect();
        $this->get(route('program.contact', ['program' => $program->slug]))->assertNotFound();
        $this->post(route('program.internship.store', ['program' => $program->slug]), ['name' => 'N', 'email' => 'n@example.com', 'about' => 'Hello'])->assertNotFound();
        $this->assertDatabaseHas('conversations', ['id' => $restricted->id]);
        $this->get(route('contact'))->assertOk();
    }

    public function test_sync_checks_sender_and_keeps_quarantine_and_legacy_threads(): void
    {
        config(['services.microsoft.tenant_id' => 'tenant-1', 'services.microsoft.client_id' => 'client', 'services.microsoft.client_secret' => 'secret']);
        $conversation = $this->contact();
        $legacy = $this->contact(email: 'legacy@example.com', name: 'Legacy Person');
        $legacy->forceFill(['reply_reference' => null])->save();
        $this->actingAs($this->admin())->patch(route('admin.conversations.disposition', $conversation), ['disposition' => 'spam']);
        $now = now()->toIso8601String();
        $message = fn ($id, $thread, $tag, $sender) => [
            'id' => $id, 'conversationId' => $thread, 'subject' => 'Re: '.$tag, 'receivedDateTime' => $now,
            'from' => ['emailAddress' => ['address' => $sender]], 'uniqueBody' => ['content' => 'Reply received'],
        ];
        Http::fake([
            'login.microsoftonline.com/*' => Http::response(['access_token' => 'app']),
            'graph.microsoft.com/*' => Http::response(['value' => [
                $message('wrong', 'spoof', $conversation->tag(), 'attacker@example.com'),
                $message('good', 'thread-one', $conversation->tag(), 'visitor@example.com'),
                $message('wrong-thread', 'thread-one', $conversation->tag(), 'attacker@example.com'),
                $message('legacy', 'legacy-thread', $legacy->tag(), 'legacy@example.com'),
            ]]),
        ]);
        $this->artisan('admin:sync-mail')->assertSuccessful();
        $this->artisan('admin:sync-mail')->assertSuccessful();
        $this->assertDatabaseMissing('messages', ['graph_message_id' => 'wrong']);
        $this->assertDatabaseMissing('messages', ['graph_message_id' => 'wrong-thread']);
        $this->assertDatabaseHas('messages', ['graph_message_id' => 'good', 'conversation_id' => $conversation->id]);
        $this->assertDatabaseHas('messages', ['graph_message_id' => 'legacy', 'conversation_id' => $legacy->id]);
        $this->assertSame('spam', $conversation->refresh()->disposition);
        $this->assertSame('waiting_on_us', $conversation->status);
        $this->assertSame(1, Conversation::needsReply()->count());
        $this->assertDatabaseCount('mail_sync_states', 1);
        $this->assertSame('success', MailSyncState::first()->last_result);
    }

    public function test_outbox_preserves_submission_and_does_not_blindly_retry_uncertain_delivery(): void
    {
        Mail::shouldReceive('to')->once()->andThrow(new \RuntimeException('simulated delivery uncertainty'));
        $this->post(route('contact.store'), ['name' => 'Visitor', 'email' => 'visitor@example.com', 'message' => 'Keep this message'])->assertRedirect();
        $conversation = Conversation::sole();
        $this->assertSame('uncertain', $conversation->notification->state);
        $this->artisan('admin:notify-intake')->assertSuccessful();
        $this->assertDatabaseHas('contact_submissions', ['email' => 'visitor@example.com']);
        $this->assertDatabaseHas('messages', ['body' => 'Keep this message']);
        $this->assertSame(1, $conversation->notification()->first()->attempts);
        $this->actingAs($this->staff())->post(route('admin.conversations.notification-review', $conversation), ['resolution' => 'pending', 'confirmed' => 1])->assertForbidden();
        $this->actingAs($this->admin())->post(route('admin.conversations.notification-review', $conversation), ['resolution' => 'sent', 'confirmed' => 1])->assertRedirect();
        $this->assertSame('sent', $conversation->notification()->first()->state);
        $this->assertDatabaseHas('staff_audits', ['event' => 'notification_reviewed_sent']);
    }

    public function test_export_is_audited_and_neutralizes_spreadsheet_formulas(): void
    {
        $conversation = $this->contact(name: '=HYPERLINK("https://example.com","Click")');
        $conversation->person->saveAs('customer');
        $response = $this->actingAs($this->admin())->get(route('admin.people.export'));
        $response->assertDownload();
        $this->assertStringContainsString("'=HYPERLINK", $response->streamedContent());
        $this->assertDatabaseHas('staff_audits', ['event' => 'people_exported']);
    }

    public function test_multiple_people_roles_are_preserved_and_independently_updated(): void
    {
        $conversation = $this->contact();
        $person = $conversation->person;
        $person->saveAs('customer', 'active_client');
        $person->saveAs('intern', 'current_intern');
        $this->assertSame(2, $person->roles()->count());
        $this->actingAs($this->admin())->get(route('admin.people', ['kind' => 'customer']))->assertOk()->assertSee('Example Visitor');
        $this->get(route('admin.people', ['kind' => 'intern']))->assertOk()->assertSee('Example Visitor');
        $this->patch(route('admin.people.update', $person), ['kind' => 'customer', 'status' => 'past_client'])->assertRedirect();
        $this->assertDatabaseHas('person_roles', ['person_id' => $person->id, 'kind' => 'customer', 'status' => 'past_client']);
        $this->assertDatabaseHas('person_roles', ['person_id' => $person->id, 'kind' => 'intern', 'status' => 'current_intern']);
    }

    public function test_duplicate_staff_send_token_is_not_sent_twice(): void
    {
        Mail::fake();
        $conversation = $this->contact();
        $this->actingAs($this->admin());
        $payload = ['send_token' => (string) Str::uuid(), 'body' => 'Hello!'];
        $this->post(route('admin.conversations.reply', $conversation), $payload)->assertSessionHas('status');
        $this->post(route('admin.conversations.reply', $conversation), $payload)->assertSessionHas('error');
        $this->assertSame(1, $conversation->messages()->where('direction', 'out')->count());
    }
}
