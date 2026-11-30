<?php

declare(strict_types=1);

namespace Msstc4Symfony\MetricsBundle\Test\Support\Cache;

use Symfony\Component\Cache\Adapter\TagAwareAdapterInterface;
use Symfony\Contracts\Service\ShutdownInterface;

interface ShutdownTagAwarePool extends TagAwareAdapterInterface, ShutdownInterface
{
}
