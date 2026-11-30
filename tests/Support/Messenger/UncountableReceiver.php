<?php

declare(strict_types=1);

namespace Msstc4Symfony\MetricsBundle\Test\Support\Messenger;

use Override;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\Transport\Receiver\ReceiverInterface;

/**
 * A receiver that cannot count its messages; the in-memory transport can since Symfony 8.2.
 */
final readonly class UncountableReceiver implements ReceiverInterface
{
    /**
     * @return list<Envelope>
     */
    #[Override]
    public function get(): iterable
    {
        return [];
    }

    #[Override]
    public function ack(Envelope $envelope): void
    {
    }

    #[Override]
    public function reject(Envelope $envelope): void
    {
    }
}
