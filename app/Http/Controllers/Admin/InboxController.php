<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\MailSyncState;
use App\Models\Program;
use App\Services\MailSync;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InboxController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->query('filter', 'all');
        $filter = in_array($filter, ['all', 'contact', 'internship', 'email', 'needs-reply', 'spam', 'trash'], true) ? $filter : 'all';
        $quarantine = in_array($filter, ['spam', 'trash'], true);
        $search = trim((string) $request->query('q'));

        $programs = Program::accessibleTo($request->user())->orderBy('name')->get();
        $program = $request->filled('program') ? $programs->firstWhere('slug', $request->query('program')) : null;
        abort_if($request->filled('program') && ! $program, 404);

        $scope = Conversation::accessibleTo($request->user())->when($program, fn ($q) => $q->where('program_id', $program->id));

        $conversations = (clone $scope)
            ->with(['person', 'submission', 'program'])
            ->where('disposition', $quarantine ? $filter : 'active')
            ->when($filter === 'contact', fn ($q) => $q->where('type', 'contact'))
            ->when($filter === 'internship', fn ($q) => $q->where('type', 'internship'))
            ->when($filter === 'email', fn ($q) => $q->where('type', 'email'))
            ->when($filter === 'needs-reply', fn ($q) => $q->needsReply())
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($q) use ($search) {
                    $q->whereHas('person', fn ($p) => $p->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%")->orWhere('organization', 'like', "%{$search}%"))
                        ->orWhere('subject', 'like', "%{$search}%")
                        ->orWhereHas('messages', fn ($m) => $m->where('body', 'like', "%{$search}%"));
                });
            })
            ->orderByDesc('last_message_at')
            ->paginate(25)
            ->withQueryString();

        $counts = (clone $scope)->active()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $dispositionCounts = (clone $scope)->selectRaw('disposition, count(*) as total')->groupBy('disposition')->pluck('total', 'disposition');

        $syncState = MailSyncState::find(MailSync::scopeKey());

        return view('admin.inbox', compact('conversations', 'counts', 'dispositionCounts', 'filter', 'search', 'quarantine', 'programs', 'program', 'syncState'));
    }
}
