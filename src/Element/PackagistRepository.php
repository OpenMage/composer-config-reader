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

/**
 * A repository that indicates whether the Packagist repository is enabled or
 * disabled.
 * @see \Eloquent\Composer\Configuration\Element\PackagistRepositoryTest
 */
class PackagistRepository implements RepositoryInterface
{
    /**
     * Construct a new Packagist repository.
     *
     * @param bool  $isEnabled True if packagist is enabled.
     * @param mixed $rawData   The raw data describing the repository.
     */
    public function __construct(
        private $isEnabled,
        private $rawData = null,
    ) {}

    /**
     * Returns true if the Packagist repository is enabled.
     *
     * @return bool True if enabled.
     */
    public function isEnabled()
    {
        return $this->isEnabled;
    }

    /**
     * Get the repository type.
     *
     * @return string The repository type.
     */
    public function type(): string
    {
        return '';
    }

    /**
     * Get the raw repository data.
     *
     * @return mixed The raw repository data.
     */
    public function rawData()
    {
        return $this->rawData;
    }
}
