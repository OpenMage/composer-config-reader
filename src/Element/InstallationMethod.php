<?php

declare(strict_types=1);

namespace Eloquent\Composer\Configuration\Element;

use Eloquent\Enumeration\AbstractEnumeration;

/**
 * An enumeration of installation methods.
 */
final class InstallationMethod extends AbstractEnumeration
{
    /**
     * Automatic installation.
     */
    public const AUTO = 'auto';

    /**
     * Installation from source.
     */
    public const SOURCE = 'source';

    /**
     * Installation from dist.
     */
    public const DIST = 'dist';
}
