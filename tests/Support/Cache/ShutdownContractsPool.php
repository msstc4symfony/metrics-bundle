<?php

declare(strict_types=1);

namespace Msstc4Symfony\MetricsBundle\Test\Support\Cache;

use Symfony\Contracts\Service\ShutdownInterface;

interface ShutdownContractsPool extends ContractsPool, ShutdownInterface
{
}
