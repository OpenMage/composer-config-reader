<?php

declare(strict_types=1);

namespace Eloquent\Composer\Configuration\Element;

use PHPUnit\Framework\TestCase;

final class StabilityTest extends TestCase
{
    public function testMembers(): void
    {
        self::assertSame(
            [
                'DEV' => Stability::DEV(),
                'ALPHA' => Stability::ALPHA(),
                'BETA' => Stability::BETA(),
                'RC' => Stability::RC(),
                'STABLE' => Stability::STABLE(),
            ],
            Stability::members(),
        );
    }
}
