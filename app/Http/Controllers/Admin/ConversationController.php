<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Services\ReplySender;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class ConversationController extends Controller
{
    public function show(Conversation $conversation): View
    {
        $conversation->load(['person', 'submission', 'messages.sender', 'notes.author', 'assignee']);

        $templates = collect(config('admin.templates.'.($conversation->isInternship() ? 'internship' : 'contact')))
            ->map(fn ($body) => str_replace('{first_name}', $conversation->person->firstName(), $body));

        return view('admin.conversation', compact('conversation', 'templates'));
    }

    public function reply(Request $request, Conversation $conversation, ReplySender $sender): RedirectResponse
    {
        $data = $request->validate(['body' => ['required', 'string', 'max:10000']]);

        try {
            $sender->send($conversation, $data['body'], $request->user());
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'The reply was not sent. Microsoft returned an error, so nothing went out. Please try again.');
        }

        return back()->with('status', 'Reply sent from '.config('services.microsoft.mailbox').'.');
    }

    public function note(Request $request, Conversation $conversation): RedirectResponse
    {
        $data = $request->validate(['body' => ['required', 'string', 'max:5000']]);
        $conversation->notes()->create(['user_id' => $request->user()->id, 'body' => $data['body']]);

        return back()->with('status', 'Internal note saved. Only staff can see it.');
    }

    public function update(Request $request, Conversation $conversation): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['sometimes', Rule::in(array_keys(config('admin.statuses')))],
            'stage' => ['sometimes', Rule::in(array_keys(config('admin.stages')))],
        ]);

        if (isset($data['stage']) && ! $conversation->isInternship()) {
            unset($data['stage']);
        }

        $conversation->update($data);

        // Moving an applicant to Hired keeps them in People as a current intern.
        if (($data['stage'] ?? null) === 'hired') {
            $conversation->person->saveAs('intern', 'current_intern');
        } elseif (in_array($data['stage'] ?? null, ['interview', 'offer'], true) && $conversation->person->kind === 'intern') {
            $conversation->person->saveAs('intern', 'interviewing');
        }

        return back()->with('status', 'Updated.');
    }

    public function savePerson(Request $request, Conversation $conversation): RedirectResponse
    {
        $data = $request->validate(['kind' => ['required', Rule::in(['customer', 'intern'])]]);
        $conversation->person->saveAs($data['kind']);

        return back()->with('status', $conversation->person->name.' is saved to People as '.($data['kind'] === 'intern' ? 'an intern' : 'a customer').'.');
    }
}
