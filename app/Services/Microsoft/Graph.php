<?php

namespace App\Services\Microsoft;

use App\Services\MailSync;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * Microsoft Graph, app-only, limited to the hello@ mailbox (see the README for the access policy).
 */
class Graph
{
    private const BASE = 'https://graph.microsoft.com/v1.0';

    public function isConfigured(): bool
    {
        return app(MicrosoftLogin::class)->isConfigured() && filled($this->mailbox());
    }

    public function mailbox(): string
    {
        return (string) config('services.microsoft.mailbox');
    }

    /**
     * Send an email from hello@. Replies to the person's last email when we have it, so it threads in their inbox.
     *
     * @return array{id: ?string, conversationId: ?string}
     */
    public function send(string $toEmail, string $toName, string $subject, string $text, ?string $replyToGraphId = null): array
    {
        $html = nl2br(e($text));
        $box = self::BASE.'/users/'.rawurlencode($this->mailbox());

        if ($replyToGraphId) {
            $draft = $this->client()->post("{$box}/messages/".rawurlencode($replyToGraphId).'/createReply', [
                'comment' => $html,
            ])->throw()->json();
        } else {
            $draft = $this->client()->post("{$box}/messages", [
                'subject' => $subject,
                'body' => ['contentType' => 'HTML', 'content' => $html],
                'toRecipients' => [['emailAddress' => ['address' => $toEmail, 'name' => $toName]]],
            ])->throw()->json();
        }

        $this->client()->post("{$box}/messages/".rawurlencode($draft['id']).'/send')->throw();

        return ['id' => $draft['id'] ?? null, 'conversationId' => $draft['conversationId'] ?? null];
    }

    /** Send a complete Laravel mailable, preserving its subject, HTML and Reply-To headers. */
    public function sendMime(string $mime): void
    {
        if (! $this->isConfigured()) {
            throw new \RuntimeException('Microsoft Graph mail is not configured.');
        }

        $this->client()->withBody(base64_encode($mime), 'text/plain')
            ->post(self::BASE.'/users/'.rawurlencode($this->mailbox()).'/sendMail')->throw();
    }

    /**
     * Emails that arrived in hello@'s inbox since a point in time, oldest first.
     *
     * @return array<int, array<string, mixed>>
     */
    public function inboxSince(Carbon $since): array
    {
        $url = self::BASE.'/users/'.rawurlencode($this->mailbox()).'/mailFolders/inbox/messages';
        $query = [
            '$filter' => 'receivedDateTime ge '.$since->copy()->utc()->format('Y-m-d\TH:i:s\Z'),
            '$orderby' => 'receivedDateTime asc',
            '$top' => 50,
            '$select' => 'id,conversationId,subject,from,receivedDateTime,uniqueBody,body',
        ];

        $messages = [];
        while ($url) {
            $page = $this->client()->withHeaders(['Prefer' => 'IdType="ImmutableId", outlook.body-content-type="text"'])
                ->get($url, $query)->throw()->json();
            array_push($messages, ...($page['value'] ?? []));
            $url = $page['@odata.nextLink'] ?? null;
            $query = [];
        }

        return $messages;
    }

    private function client()
    {
        return Http::withToken($this->appToken())
            ->withHeaders(['Prefer' => 'IdType="ImmutableId"'])
            ->acceptJson()
            ->timeout(20);
    }

    private function appToken(): string
    {
        return Cache::remember('microsoft.graph.app_token.'.MailSync::scopeKey(), now()->addMinutes(50), function () {
            return Http::asForm()->post('https://login.microsoftonline.com/'.config('services.microsoft.tenant_id').'/oauth2/v2.0/token', [
                'client_id' => config('services.microsoft.client_id'),
                'client_secret' => config('services.microsoft.client_secret'),
                'grant_type' => 'client_credentials',
                'scope' => 'https://graph.microsoft.com/.default',
            ])->throw()->json('access_token');
        });
    }
}
