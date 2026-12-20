<?php

namespace App\Console\Commands;

use App\Services\MailSync;
use App\Services\Microsoft\Graph;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class SyncMailbox extends Command
{
    protected $signature = 'admin:sync-mail';

    protected $description = 'Bring replies sent to the shared mailbox into the staff inbox';

    public function handle(Graph $graph, MailSync $sync): int
    {
        if (! $graph->isConfigured()) {
            $this->warn('Microsoft mail is not configured.');

            return app()->environment('production') ? self::FAILURE : self::SUCCESS;
        }

        $lock = Cache::lock('admin.mail_sync.'.MailSync::scopeKey(), 600);
        if (! $lock->get()) {
            $this->info('Another mailbox sync is already running.');

            return self::SUCCESS;
        }

        try {
            $added = $sync->run($graph);
            $this->info("Added {$added} ".str('reply')->plural($added).'.');

            return self::SUCCESS;
        } catch (\Throwable $e) {
            // Do not emit raw Graph response bodies or credentials into cron logs.
            $this->error('Mailbox synchronization failed. Previous cursor preserved.');

            return self::FAILURE;
        } finally {
            $lock->release();
        }
    }
}
