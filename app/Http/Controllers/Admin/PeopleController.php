<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Person;
use App\Models\PersonRole;
use App\Models\Program;
use App\Models\StaffAudit;
use App\Models\User;
use App\Services\Microsoft\Graph;
use App\Services\ReplySender;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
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

        $programs = Program::accessibleTo($request->user())->orderBy('name')->get();
        $program = $request->filled('program') ? $programs->firstWhere('slug', $request->query('program')) : null;
        abort_if($request->filled('program') && ! $program, 404);
        $scope = Person::inDirectory()->accessibleTo($request->user())->when($program, fn ($q) => $q->where('program_id', $program->id));
        $people = $this->query($request->user(), $kind, $search, $program)->with(['latestConversation', 'program', 'roles'])->paginate(25)->withQueryString();
        $allCount = (clone $scope)->count();
        $counts = PersonRole::whereIn('person_id', (clone $scope)->select('id'))
            ->selectRaw('kind, count(*) as total')->groupBy('kind')->pluck('total', 'kind');

        return view('admin.people', compact('people', 'counts', 'kind', 'search', 'programs', 'program', 'allCount'));
    }

    public function compose(Request $request, Person $person, Graph $graph): View
    {
        abort_unless($person->accessibleToUser($request->user()), 404);
        abort_unless($person->roles()->exists(), 404);
        $logOnly = ! $graph->isConfigured() && config('mail.default') === 'log';

        return view('admin.people-compose', compact('person', 'logOnly'));
    }

    public function sendEmail(Request $request, Person $person, ReplySender $sender): RedirectResponse
    {
        abort_unless($person->accessibleToUser($request->user()), 404);
        abort_unless($person->roles()->exists(), 404);

        $data = $request->validate([
            'subject' => ['required', 'string', 'max:200', 'not_regex:/[\r\n\x00]/'],
            'body' => ['required', 'string', 'max:10000'],
            'send_token' => ['nullable', 'uuid'],
        ]);

        if (! empty($data['send_token']) && ! Cache::add(
            'admin.send_attempt.'.$request->user()->id.'.'.$data['send_token'], true, now()->addDay()
        )) {
            return back()->withInput()->with('error', 'This send was already attempted. Check the shared mailbox before trying again.');
        }

        try {
            $conversation = DB::transaction(function () use ($person, $data, $request, $sender) {
                $conversation = $person->conversations()->create([
                    'type' => 'email',
                    'program_id' => $person->program_id,
                    'subject' => $data['subject'],
                ]);

                $sender->send($conversation, $data['body'], $request->user(), initial: true);

                return $conversation;
            });
        } catch (Throwable $e) {
            Log::warning('Staff email delivery could not be confirmed', ['error_type' => get_class($e), 'person_id' => $person->id]);

            return redirect()->route('admin.people.compose', $person)->withInput()
                ->with('error', 'The email could not be confirmed as sent. Check the mailbox before trying again.');
        }

        $logOnly = ! app(Graph::class)->isConfigured() && config('mail.default') === 'log';

        return redirect()->route('admin.conversations.show', $conversation)
            ->with('status', $logOnly ? 'Test email logged locally (not delivered).' : 'Email sent from '.config('services.microsoft.mailbox').'.');
    }

    public function update(Request $request, Person $person)
    {
        abort_unless($person->accessibleToUser($request->user()), 404);
        $kind = $request->input('kind', $person->kind);
        abort_unless($person->roles()->where('kind', $kind)->exists(), 404);
        $statuses = array_keys(config("admin.person_statuses.{$kind}", []));
        $data = $request->validate(['status' => ['required', Rule::in($statuses)]]);
        $person->updateRole($kind, $data['status']);

        return back()->with('status', "{$person->name}'s ".ucfirst($kind).' status updated.');
    }

    public function export(Request $request): StreamedResponse
    {
        abort_unless($request->user()->isAdministrator(), 403);
        $program = $request->filled('program') ? Program::accessibleTo($request->user())->where('slug', $request->query('program'))->firstOrFail() : null;
        $kind = in_array($request->query('kind'), ['customer', 'intern'], true) ? $request->query('kind') : null;
        $people = $this->query($request->user(), $kind, trim((string) $request->query('q')), $program)->with(['program', 'roles'])->get();
        StaffAudit::create(['user_id' => $request->user()->id, 'event' => 'people_exported', 'entity_type' => 'people', 'program_id' => $program?->id]);

        return response()->streamDownload(function () use ($people, $kind) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Name', 'Email', 'Organization or school', 'Program', 'Kind', 'Status', 'Came from', 'Saved']);
            foreach ($people as $p) {
                foreach ($p->roles as $role) {
                    if ($kind && $role->kind !== $kind) {
                        continue;
                    }
                    fputcsv($out, array_map($this->csvCell(...), [$p->name, $p->email, $p->organization, $p->program->name, ucfirst($role->kind), $role->statusLabel(), str_replace('_', ' ', (string) $p->source), $role->saved_at?->toDateString()]));
                }
            }
            fclose($out);
        }, 'smith-collaborative-people-'.now()->toDateString().'.csv', ['Content-Type' => 'text/csv']);
    }

    private function query(User $user, ?string $kind, string $search, ?Program $program = null)
    {
        return Person::inDirectory()->accessibleTo($user)
            ->when($program, fn ($q) => $q->where('program_id', $program->id))
            ->when(in_array($kind, ['customer', 'intern'], true), fn ($q) => $q->whereHas('roles', fn ($roles) => $roles->where('kind', $kind)))
            ->when($search !== '', fn ($q) => $q->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%")->orWhere('organization', 'like', "%{$search}%")))
            ->orderBy('name');
    }

    private function csvCell(?string $value): string
    {
        $value ??= '';

        return preg_match('/^[\x00-\x20]*[=+@-]/', $value) || preg_match('/^[\t\r\n]/', $value) ? "'".$value : $value;
    }
}
