<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\StaffAudit;
use App\Services\ReplySender;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class ConversationController extends Controller
{
    public function show(Request $request, Conversation $conversation): View
    {
        $this->authorizeConversation($request, $conversation);
        $conversation->load(['person.roles', 'submission', 'messages.sender', 'notes.author', 'events.actor', 'notification', 'assignee']);

        $templates = collect(config('admin.templates.'.($conversation->isInternship() ? 'internship' : 'contact')))
            ->map(fn ($body) => str_replace('{first_name}', $conversation->person->firstName(), $body));

        return view('admin.conversation', compact('conversation', 'templates'));
    }

    public function reply(Request $request, Conversation $conversation, ReplySender $sender): RedirectResponse
    {
        $this->authorizeConversation($request, $conversation);
        abort_unless($conversation->isActive(), 409, 'Restore this conversation to the inbox before taking this action.');

        $data = $request->validate(['body' => ['required', 'string', 'max:10000'], 'send_token' => ['nullable', 'uuid']]);

        if (! empty($data['send_token']) && ! Cache::add(
            'admin.send_attempt.'.$request->user()->id.'.'.$data['send_token'], true, now()->addDay()
        )) {
            return back()->withInput()->with('error', 'This send was already attempted. Check the shared mailbox before trying again.');
        }

        try {
            $sender->send($conversation, $data['body'], $request->user());
        } catch (Throwable $e) {
            Log::warning('Staff reply delivery could not be confirmed', ['error_type' => get_class($e), 'conversation_id' => $conversation->id]);

            return back()->withInput()->with('error', 'The reply could not be confirmed as sent. Check the shared mailbox before retrying.');
        }

        return back()->with('status', 'Reply sent from '.config('services.microsoft.mailbox').'.');
    }

    public function note(Request $request, Conversation $conversation): RedirectResponse
    {
        $this->authorizeConversation($request, $conversation);
        $data = $request->validate(['body' => ['required', 'string', 'max:5000']]);
        $conversation->notes()->create(['user_id' => $request->user()->id, 'body' => $data['body']]);

        return back()->with('status', 'Internal note saved. Only staff can see it.');
    }

    public function update(Request $request, Conversation $conversation): RedirectResponse
    {
        $this->authorizeConversation($request, $conversation);
        abort_unless($conversation->isActive(), 409, 'Restore this conversation to the inbox before taking this action.');

        $data = $request->validate([
            'status' => ['sometimes', Rule::in(array_keys(config('admin.statuses')))],
            'stage' => ['sometimes', Rule::in(array_keys(config('admin.stages')))],
        ]);

        if (isset($data['stage']) && ! $conversation->isInternship()) {
            unset($data['stage']);
        }

        DB::transaction(function () use ($conversation, $data, $request) {
            $current = Conversation::query()->lockForUpdate()->findOrFail($conversation->id);
            abort_unless($current->isActive(), 409, 'Restore this conversation before updating it.');
            foreach ($data as $field => $value) {
                if ($current->{$field} !== $value) {
                    $current->events()->create([
                        'user_id' => $request->user()->id,
                        'event' => $field.'_changed',
                        'previous_value' => $current->{$field},
                        'new_value' => $value,
                    ]);
                }
            }
            $current->update($data);

            if (($data['stage'] ?? null) === 'hired') {
                $current->person->saveAs('intern', 'current_intern');
            } elseif (in_array($data['stage'] ?? null, ['interview', 'offer'], true) && $current->person->roles()->where('kind', 'intern')->exists()) {
                $current->person->saveAs('intern', 'interviewing');
            }
        });

        return back()->with('status', 'Updated.');
    }

    public function disposition(Request $request, Conversation $conversation): RedirectResponse
    {
        $this->authorizeConversation($request, $conversation);
        $data = $request->validate([
            'disposition' => ['required', Rule::in(array_keys(Conversation::DISPOSITIONS))],
        ]);
        $target = $data['disposition'];

        DB::transaction(function () use ($conversation, $target, $request) {
            $current = Conversation::query()->lockForUpdate()->findOrFail($conversation->id);
            $previous = $current->disposition;
            if ($previous === $target) {
                return;
            }

            $current->forceFill([
                'disposition' => $target,
                'disposition_changed_by' => $request->user()->id,
                'disposition_changed_at' => now(),
            ])->save();

            $current->events()->create([
                'user_id' => $request->user()->id,
                'event' => 'disposition_changed',
                'previous_value' => $previous,
                'new_value' => $target,
            ]);
        });

        $message = match ($target) {
            'spam' => 'Conversation moved to Spam. Outlook is unchanged.',
            'trash' => 'Conversation moved to Trash. Outlook is unchanged.',
            default => 'Conversation restored to the inbox.',
        };

        return redirect()->route('admin.conversations.show', $conversation)->with('status', $message);
    }

    public function savePerson(Request $request, Conversation $conversation): RedirectResponse
    {
        $this->authorizeConversation($request, $conversation);
        abort_unless($conversation->isActive(), 409, 'Restore this conversation to the inbox before taking this action.');

        $data = $request->validate(['kind' => ['required', Rule::in(['customer', 'intern'])]]);
        $conversation->person->saveAs($data['kind']);

        return back()->with('status', $conversation->person->name.' is saved to People as '.($data['kind'] === 'intern' ? 'an intern' : 'a customer').'.');
    }

    public function reviewNotification(Request $request, Conversation $conversation): RedirectResponse
    {
        $this->authorizeConversation($request, $conversation);
        abort_unless($request->user()->isAdministrator() && $conversation->isActive(), 403);
        $data = $request->validate(['resolution' => ['required', Rule::in(['sent', 'pending'])], 'confirmed' => ['accepted']]);
        DB::transaction(function () use ($conversation, $request, $data) {
            $notification = $conversation->notification()->lockForUpdate()->firstOrFail();
            abort_unless(in_array($notification->state, ['uncertain', 'blocked'], true), 409);
            $notification->update(['state' => $data['resolution'], 'sent_at' => $data['resolution'] === 'sent' ? now() : null]);
            StaffAudit::create(['user_id' => $request->user()->id, 'event' => 'notification_reviewed_'.$data['resolution'], 'entity_type' => 'conversation', 'entity_id' => $conversation->id, 'program_id' => $conversation->program_id]);
        });

        return back()->with('status', 'Notification review saved.');
    }

    public function destroy(Request $request, Conversation $conversation): RedirectResponse
    {
        $this->authorizeConversation($request, $conversation);
        abort_unless($request->user()->isAdministrator(), 403);
        $request->validate(['confirmation' => ['required', Rule::in(['DELETE'])]]);

        DB::transaction(function () use ($conversation, $request) {
            $current = Conversation::query()->lockForUpdate()->findOrFail($conversation->id);
            abort_unless($current->disposition === 'trash', 409, 'Move the conversation to Trash before permanently deleting it.');
            $submission = $current->submission;

            StaffAudit::create([
                'user_id' => $request->user()->id,
                'event' => 'conversation_permanently_deleted',
                'entity_type' => 'conversation',
                'entity_id' => $current->id,
                'program_id' => $current->program_id,
            ]);

            $current->delete();

            if ($submission && ! Conversation::where('submission_type', $submission->getMorphClass())
                ->where('submission_id', $submission->getKey())->exists()) {
                $submission->delete();
            }
        });

        return redirect()->route('admin.inbox', ['filter' => 'trash'])
            ->with('status', 'Conversation and its linked submission permanently deleted. People and Outlook are unchanged.');
    }

    private function authorizeConversation(Request $request, Conversation $conversation): void
    {
        abort_unless($conversation->accessibleToUser($request->user()), 404);
    }
}
