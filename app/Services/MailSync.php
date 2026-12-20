<?php

namespace App\Services;

use App\Models\Conversation;
use App\Models\MailSyncState;
use App\Models\Message;
use App\Services\Microsoft\Graph;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class MailSync
{
    public static function scopeKey(): string
    {
        return hash('sha256', implode('|', [
            app()->environment(), config('services.microsoft.tenant_id'), config('services.microsoft.client_id'),
            strtolower((string) config('services.microsoft.mailbox')),
        ]));
    }

    public function run(Graph $graph): int
    {
        $start = now()->utc();
        $state = MailSyncState::firstOrCreate(['scope_key' => self::scopeKey()], [
            'started_at' => Carbon::parse(Cache::get('admin.mail_synced_until', app()->environment('production') ? $start : $start->copy()->subDays(2)))->utc(),
            'cursor_at' => Carbon::parse(Cache::get('admin.mail_synced_until', app()->environment('production') ? $start : $start->copy()->subDays(2)))->utc(),
        ]);
        $since = $state->cursor_at->copy()->subMinutes(5)->max($state->started_at);
        $added = 0;

        try {
            foreach ($graph->inboxSince($since) as $email) {
                $from = strtolower(trim($email['from']['emailAddress']['address'] ?? ''));
                if ($from === '' || $from === strtolower($graph->mailbox()) || empty($email['id']) || empty($email['receivedDateTime'])) {
                    continue;
                }

                $received = Carbon::parse($email['receivedDateTime'])->utc();
                if ($received->lt($state->started_at)) {
                    continue;
                }
                $conversation = $this->match($email, $from);
                if (! $conversation) {
                    continue;
                }

                $added += DB::transaction(function () use ($conversation, $email, $from, $received) {
                    $current = Conversation::query()->lockForUpdate()->find($conversation->id);
                    if (! $current || Message::where('graph_message_id', $email['id'])->exists()) {
                        return 0;
                    }
                    if (strtolower($current->person->email) !== $from) {
                        return 0;
                    }

                    $body = trim($email['uniqueBody']['content'] ?? '') ?: trim($email['body']['content'] ?? '');
                    $current->messages()->create([
                        'direction' => 'in',
                        'channel' => 'email',
                        'from_name' => $email['from']['emailAddress']['name'] ?? null,
                        'from_email' => $from,
                        'body' => $body !== '' ? $body : '(No text in this email.)',
                        'graph_message_id' => $email['id'],
                        'sent_at' => $received,
                    ]);
                    // Quarantined conversations remain quarantined; their unread reply status survives restore.
                    $current->forceFill([
                        'status' => 'waiting_on_us',
                        'graph_conversation_id' => $current->graph_conversation_id ?? ($email['conversationId'] ?? null),
                        'last_message_at' => $current->last_message_at ? $current->last_message_at->max($received) : $received,
                    ])->save();

                    return 1;
                });
            }
            $state->update([
                'cursor_at' => $state->cursor_at->max($start), 'last_success_at' => now(),
                'last_added' => $added, 'last_result' => 'success',
            ]);
        } catch (\Throwable $e) {
            $state->update(['last_failure_at' => now(), 'last_result' => 'failed']);
            throw $e;
        }

        return $added;
    }

    private function match(array $email, string $from): ?Conversation
    {
        $thread = $email['conversationId'] ?? null;
        if ($thread) {
            $matches = Conversation::where('graph_conversation_id', $thread)->with('person')->limit(2)->get();
            if ($matches->isNotEmpty()) {
                return $matches->count() === 1 && strtolower($matches[0]->person->email) === $from ? $matches[0] : null;
            }
        }

        if (! preg_match('/\[SC-([a-zA-Z0-9]+)\]/', $email['subject'] ?? '', $tag)) {
            return null;
        }

        $conversation = ctype_digit($tag[1])
            ? Conversation::whereNull('reply_reference')->find((int) $tag[1])
            : Conversation::where('reply_reference', $tag[1])->first();

        return $conversation && strtolower($conversation->person->email) === $from ? $conversation : null;
    }
}
