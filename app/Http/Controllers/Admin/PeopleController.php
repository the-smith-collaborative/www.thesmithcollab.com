<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Person;
use App\Services\Microsoft\Graph;
use App\Services\ReplySender;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class PeopleController extends Controller
{
    public function index(Request $request): View
    {
        $kind = $request->query('kind');
        $search = trim((string) $request->query('q'));

        $people = $this->query($kind, $search)->with('latestConversation')->paginate(25)->withQueryString();
        $counts = Person::inDirectory()->selectRaw('kind, count(*) as total')->groupBy('kind')->pluck('total', 'kind');

        return view('admin.people', compact('people', 'counts', 'kind', 'search'));
    }

    public function compose(Person $person, Graph $graph): View
    {
        abort_unless($person->kind, 404);
        $logOnly = ! $graph->isConfigured() && config('mail.default') === 'log';

        return view('admin.people-compose', compact('person', 'logOnly'));
    }

    public function sendEmail(Request $request, Person $person, ReplySender $sender): RedirectResponse
    {
        abort_unless($person->kind, 404);

        $data = $request->validate([
            'subject' => ['required', 'string', 'max:200', 'not_regex:/[\r\n\x00]/'],
            'body' => ['required', 'string', 'max:10000'],
        ]);

        try {
            $conversation = DB::transaction(function () use ($person, $data, $request, $sender) {
                $conversation = $person->conversations()->create([
                    'type' => 'email',
                    'subject' => $data['subject'],
                ]);

                $sender->send($conversation, $data['body'], $request->user(), initial: true);

                return $conversation;
            });
        } catch (Throwable $e) {
            report($e);

            return redirect()->route('admin.people.compose', $person)->withInput()
                ->with('error', 'The email could not be confirmed as sent. Check the mailbox before trying again.');
        }

        $logOnly = ! app(Graph::class)->isConfigured() && config('mail.default') === 'log';

        return redirect()->route('admin.conversations.show', $conversation)
            ->with('status', $logOnly ? 'Test email logged locally (not delivered).' : 'Email sent from '.config('services.microsoft.mailbox').'.');
    }

    public function update(Request $request, Person $person)
    {
        $statuses = array_keys(config("admin.person_statuses.{$person->kind}", []));
        $data = $request->validate(['status' => ['required', Rule::in($statuses)]]);
        $person->update($data);

        return back()->with('status', "{$person->name} is now ".$person->statusLabel().'.');
    }

    public function export(Request $request): StreamedResponse
    {
        $people = $this->query($request->query('kind'), trim((string) $request->query('q')))->get();

        return response()->streamDownload(function () use ($people) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Name', 'Email', 'Organization or school', 'Kind', 'Status', 'Came from', 'Saved']);
            foreach ($people as $p) {
                fputcsv($out, [$p->name, $p->email, $p->organization, ucfirst((string) $p->kind), $p->statusLabel(), str_replace('_', ' ', (string) $p->source), $p->saved_at?->toDateString()]);
            }
            fclose($out);
        }, 'smith-collaborative-people-'.now()->toDateString().'.csv', ['Content-Type' => 'text/csv']);
    }

    private function query(?string $kind, string $search)
    {
        return Person::inDirectory()
            ->when(in_array($kind, ['customer', 'intern'], true), fn ($q) => $q->where('kind', $kind))
            ->when($search !== '', fn ($q) => $q->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%")->orWhere('organization', 'like', "%{$search}%")))
            ->orderBy('name');
    }
}
