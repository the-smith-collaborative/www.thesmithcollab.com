<?php

namespace App\Services;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use App\Services\Microsoft\Graph;
use Illuminate\Mail\Message as MailMessage;
use Illuminate\Support\Facades\Mail;

/**
 * Sends a staff reply from hello@ and records it on the conversation.
 * Uses Microsoft Graph when it is configured; otherwise Laravel's mailer (on a Mac that writes to the log).
 */
class ReplySender
{
    public function __construct(private Graph $graph) {}

    public function send(Conversation $conversation, string $body, User $user, bool $initial = false): Message
    {
        if (! $conversation->fresh()->isActive()) {
            throw new \RuntimeException('Restore the conversation before sending a reply.');
        }

        $person = $conversation->person;
        $subject = $initial ? $conversation->initialSubject() : $conversation->replySubject();
        $graphId = null;

        if ($this->graph->isConfigured()) {
            $result = $this->graph->send($person->email, $person->name, $subject, $body, $initial ? null : $conversation->latestInboundEmail()?->graph_message_id);
            $graphId = $result['id'];
            if ($result['conversationId'] && ! $conversation->graph_conversation_id) {
                $conversation->graph_conversation_id = $result['conversationId'];
            }
        } else {
            if (app()->environment('production')) {
                throw new \RuntimeException('Microsoft mail is not configured for production.');
            }
            Mail::raw($body, function (MailMessage $mail) use ($person, $subject) {
                $mail->from(config('services.microsoft.mailbox'), config('site.name'))
                    ->to($person->email, $person->name)
                    ->subject($subject);
            });
        }

        $message = $conversation->messages()->create([
            'direction' => 'out',
            'channel' => 'email',
            'from_name' => $user->name,
            'from_email' => config('services.microsoft.mailbox'),
            'body' => $body,
            'sent_by' => $user->id,
            'graph_message_id' => $graphId,
            'sent_at' => now(),
        ]);

        $conversation->forceFill([
            'status' => $conversation->status === 'closed' ? 'closed' : 'replied',
            'assigned_to' => $conversation->assigned_to ?? $user->id,
            'last_message_at' => $message->sent_at,
        ])->save();

        return $message;
    }
}
