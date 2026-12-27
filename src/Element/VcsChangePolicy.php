<?php

declare(strict_types=1);

namespace Eloquent\Composer\Configuration\Element;

use Eloquent\Enumeration\AbstractEnumeration;

/**
 * An enumeration of version control working copy change policies.
 */
final class VcsChangePolicy extends AbstractEnumeration
{
    /**
     * Ignore working copy changes.
     */
    public const IGNORE = false;

    /**
     * Discard working copy changes.
     */
    public const DISCARD = true;

    /**
     * Stash working copy changes and re-apply.
     */
    public const STASH = 'stash';
}
