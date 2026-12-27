<?php

declare(strict_types=1);

/*
 * This file is part of the Composer configuration reader package.
 *
 * Copyright © 2016 Erin Millard
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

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
