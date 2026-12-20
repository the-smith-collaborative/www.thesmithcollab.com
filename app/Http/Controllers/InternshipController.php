<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInternInterestRequest;
use App\Mail\InternInterestSubmitted;
use App\Models\InternInterest;
use App\Services\InboxRecorder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Throwable;

class InternshipController extends Controller
{
    /**
     * Save an internship interest form and email it to the site inbox.
     */
    public function store(StoreInternInterestRequest $request, InboxRecorder $inbox): RedirectResponse
    {
        $interest = InternInterest::create($request->safe()->except('website'));
        $inbox->internship($interest);

        try {
            Mail::to(config('site.inbox'))->send(new InternInterestSubmitted($interest));
        } catch (Throwable $e) {
            report($e);
        }

        return redirect()->to(route('internship').'#connect')
            ->with('status', "Thanks, {$interest->name}. We got your interest and will be in touch.");
    }
}
