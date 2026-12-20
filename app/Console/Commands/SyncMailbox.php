<?php

namespace App\Console\Commands;

use App\Models\Conversation;
use App\Models\Message;
use App\Services\Microsoft\Graph;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

/**
 * Pulls replies from hello@'s inbox into their conversations.
 * A reply is matched by its Outlook conversation, then by the [SC-123] tag in the subject.
 * Anything that doesn't match stays in Outlook untouched.
 */
class SyncMailbox extends Command
{
    protected $signature = 'admin:sync-mail';

    protected $description = 'Bring replies sent to hello@ into the staff inbox';

    public function handle(Graph $graph): int
    {
        if (! $graph->isConfigured()) {
            $this->warn('Microsoft is not configured yet, so there is nothing to sync.');

            return self::SUCCESS;
        }

        $since = Carbon::parse(Cache::get('admin.mail_synced_until', now()->subDays(2)));
        $newest = $since;
        $added = 0;

        foreach ($graph->inboxSince($since) as $email) {
            $received = Carbon::parse($email['receivedDateTime']);
            $newest = $received->greaterThan($newest) ? $received : $newest;
            $from = strtolower($email['from']['emailAddress']['address'] ?? '');

            if ($from === '' || $from === strtolower($graph->mailbox()) || Message::where('graph_message_id', $email['id'])->exists()) {
                continue;
            }

            $conversation = $this->match($email);
            if (! $conversation) {
                continue;
            }

            $body = trim($email['uniqueBody']['content'] ?? '') ?: trim($email['body']['content'] ?? '');

            $conversation->messages()->create([
                'direction' => 'in',
                'channel' => 'email',
                'from_name' => $email['from']['emailAddress']['name'] ?? null,
                'from_email' => $from,
                'body' => $body !== '' ? $body : '(No text in this email.)',
                'graph_message_id' => $email['id'],
                'sent_at' => $received,
            ]);

            $conversation->forceFill([
                'status' => 'waiting_on_us',
                'graph_conversation_id' => $conversation->graph_conversation_id ?? ($email['conversationId'] ?? null),
                'last_message_at' => $received,
            ])->save();

            $added++;
        }

        Cache::forever('admin.mail_synced_until', $newest->toIso8601String());
        $this->info("Added {$added} ".str('reply')->plural($added).'.');

        return self::SUCCESS;
    }

    private function match(array $email): ?Conversation
    {
        if (! empty($email['conversationId'])) {
            $found = Conversation::where('graph_conversation_id', $email['conversationId'])->first();
            if ($found) {
                return $found;
            }
        }

        if (preg_match('/\[SC-(\d+)\]/', $email['subject'] ?? '', $m)) {
            return Conversation::find((int) $m[1]);
        }

        return null;
    }
}
