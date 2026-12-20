<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Models\ContactSubmission;
use App\Models\IntakeNotification;
use App\Models\Program;
use App\Services\InboxRecorder;
use App\Services\IntakeNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class ContactController extends Controller
{
    /**
     * Save a contact form submission and email it to the site inbox.
     * The submission is kept even if the email fails, so nothing is lost.
     */
    public function store(StoreContactRequest $request, InboxRecorder $inbox, IntakeNotifier $notifier, ?Program $program = null): RedirectResponse
    {
        $program ??= Program::where('slug', 'general')->firstOrFail();
        abort_unless($program->permitsIntake('contact'), 404);
        [$submission, $notification] = DB::transaction(function () use ($request, $program, $inbox) {
            $intake = ContactSubmission::create($request->safe()->except('website') + ['program_id' => $program->id]);
            $conversation = $inbox->contact($intake);
            $notification = IntakeNotification::create(['conversation_id' => $conversation->id]);

            return [$intake, $notification];
        });

        // The outbox is committed before attempting delivery; pending work is recovered by the scheduler.
        $notifier->deliver($notification->id);

        return redirect()->to(($program->slug === 'general' ? route('contact') : route('program.contact', ['program' => $program->slug])).'#contact-form')
            ->with('status', "Thanks, {$submission->name}. We got your details and will follow up soon.");
    }
}
