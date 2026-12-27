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
 * Represents the archiving configuration for a package.
 * @see \Eloquent\Composer\Configuration\Element\ArchiveConfigurationTest
 */
class ArchiveConfiguration
{
    /**
     * Construct a new archive configuration.
     *
     * @param array<integer,string>|null $exclude A list of patterns to exclude from the archive.
     */
    public function __construct(?array $exclude = null, $rawData = null)
    {
        $exclude ??= [];

        $this->exclude = $exclude;
        $this->rawData = $rawData;
    }

    /**
     * Get the patterns of excluded files.
     *
     * @return array<integer,string> The exclude patterns.
     */
    public function exclude(): array
    {
        return $this->exclude;
    }

    /**
     * Get the raw configuration data.
     *
     * @return mixed The raw configuration data.
     */
    public function rawData()
    {
        return $this->rawData;
    }

    private readonly ?array $exclude;
    private $rawData;
}
