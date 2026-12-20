<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Mail\ContactSubmitted;
use App\Models\ContactSubmission;
use App\Services\InboxRecorder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    /**
     * Save a contact form submission and email it to the site inbox.
     * The submission is kept even if the email fails, so nothing is lost.
     */
    public function store(StoreContactRequest $request, InboxRecorder $inbox): RedirectResponse
    {
        $submission = ContactSubmission::create($request->safe()->except('website'));
        $inbox->contact($submission);

        try {
            Mail::to(config('site.inbox'))->send(new ContactSubmitted($submission));
        } catch (Throwable $e) {
            report($e);
        }

        return redirect()->to(route('contact').'#contact-form')
            ->with('status', "Thanks, {$submission->name}. We got your details and will follow up soon.");
    }
}
