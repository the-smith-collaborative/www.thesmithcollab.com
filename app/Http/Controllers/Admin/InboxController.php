<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InboxController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->query('filter', 'all');
        $search = trim((string) $request->query('q'));

        $conversations = Conversation::query()
            ->with(['person', 'submission'])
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

        $counts = Conversation::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.inbox', compact('conversations', 'counts', 'filter', 'search'));
    }
}
