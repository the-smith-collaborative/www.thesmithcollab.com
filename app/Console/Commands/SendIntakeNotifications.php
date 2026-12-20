<?php

namespace App\Console\Commands;

use App\Models\IntakeNotification;
use App\Services\IntakeNotifier;
use App\Services\Microsoft\Graph;
use Illuminate\Console\Command;

class SendIntakeNotifications extends Command
{
    protected $signature = 'admin:notify-intake';

    protected $description = 'Send pending intake notifications and expose uncertain delivery for review';

    public function handle(IntakeNotifier $notifier): int
    {
        IntakeNotification::where('state', 'sending')->where('attempted_at', '<', now()->subMinutes(15))->update(['state' => 'uncertain']);
        if (config('mail.default') === 'graph' && app(Graph::class)->isConfigured()) {
            IntakeNotification::where('state', 'blocked')->update(['state' => 'pending']);
        }

        IntakeNotification::where('state', 'pending')->orderBy('id')->limit(50)->pluck('id')
            ->each(fn ($id) => $notifier->deliver($id));

        return self::SUCCESS;
    }
}
