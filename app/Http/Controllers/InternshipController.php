<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInternInterestRequest;
use App\Models\IntakeNotification;
use App\Models\InternInterest;
use App\Models\Program;
use App\Services\InboxRecorder;
use App\Services\IntakeNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class InternshipController extends Controller
{
    /**
     * Save an internship interest form and email it to the site inbox.
     */
    public function store(StoreInternInterestRequest $request, InboxRecorder $inbox, IntakeNotifier $notifier, ?Program $program = null): RedirectResponse
    {
        $program ??= Program::where('slug', 'general')->firstOrFail();
        abort_unless($program->permitsIntake('internship'), 404);
        [$interest, $notification] = DB::transaction(function () use ($request, $program, $inbox) {
            $intake = InternInterest::create($request->safe()->except('website') + ['program_id' => $program->id]);
            $conversation = $inbox->internship($intake);
            $notification = IntakeNotification::create(['conversation_id' => $conversation->id]);

            return [$intake, $notification];
        });

        // The outbox is committed before attempting delivery; pending work is recovered by the scheduler.
        $notifier->deliver($notification->id);

        return redirect()->to(($program->slug === 'general' ? route('internship') : route('program.internship', ['program' => $program->slug])).'#connect')
            ->with('status', "Thanks, {$interest->name}. We got your interest and will be in touch.");
    }
}
