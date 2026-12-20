<?php

namespace App\Services;

use App\Mail\ContactSubmitted;
use App\Mail\InternInterestSubmitted;
use App\Models\IntakeNotification;
use App\Services\Microsoft\Graph;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class IntakeNotifier
{
    public function deliver(int $notificationId): void
    {
        $record = DB::transaction(function () use ($notificationId) {
            $record = IntakeNotification::query()->lockForUpdate()->find($notificationId);
            if (! $record || $record->state !== 'pending') {
                return null;
            }

            // A configuration failure occurs before calling mail, so retry is safe.
            if (app()->environment('production') && (config('mail.default') !== 'graph' || ! app(Graph::class)->isConfigured())) {
                $record->update(['state' => 'blocked']);

                return null;
            }

            $record->update(['state' => 'sending', 'attempts' => $record->attempts + 1, 'attempted_at' => now()]);

            return $record;
        });

        if (! $record) {
            return;
        }

        try {
            $conversation = $record->conversation;
            if (! $conversation || ! $conversation->submission) {
                $record->update(['state' => 'cancelled']);

                return;
            }
            if (! $conversation->isActive()) {
                $record->update(['state' => 'cancelled']);

                return;
            }
            $mailable = $conversation->isInternship()
                ? new InternInterestSubmitted($conversation->submission)
                : new ContactSubmitted($conversation->submission);
            Mail::to(config('site.inbox'))->send($mailable);
            $record->update(['state' => 'sent', 'sent_at' => now()]);
        } catch (\Throwable $e) {
            // A network failure can occur after Graph accepted a request. Never auto-resend an uncertain notification.
            $record->update(['state' => 'uncertain']);
        }
    }
}
