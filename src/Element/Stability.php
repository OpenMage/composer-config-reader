<?php

declare(strict_types=1);

namespace Eloquent\Composer\Configuration\Element;

use Eloquent\Enumeration\AbstractEnumeration;

/**
 * An enumeration of package stabilities.
 * @see \Eloquent\Composer\Configuration\Element\StabilityTest
 */
final class Stability extends AbstractEnumeration
{
    /**
     * Development stability.
     */
    public const DEV = 'dev';

    /**
     * Alpha stability.
     */
    public const ALPHA = 'alpha';

    /**
     * Beta stability.
     */
    public const BETA = 'beta';

    /**
     * Release candidate stability.
     */
    public const RC = 'rc';

    /**
     * Stable stability.
     */
    public const STABLE = 'stable';
}
