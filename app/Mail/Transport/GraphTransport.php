<?php

namespace App\Mail\Transport;

use App\Services\Microsoft\Graph;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;

/** Delivers Laravel mailables through the scoped Microsoft 365 shared mailbox. */
class GraphTransport extends AbstractTransport
{
    public function __construct(private Graph $graph)
    {
        parent::__construct();
    }

    protected function doSend(SentMessage $message): void
    {
        if (strcasecmp($message->getEnvelope()->getSender()->getAddress(), $this->graph->mailbox()) !== 0) {
            throw new TransportException('The Graph mailer must send from the configured shared mailbox.');
        }

        $this->graph->sendMime($message->toString());
    }

    public function __toString(): string
    {
        return 'microsoft-graph';
    }
}
