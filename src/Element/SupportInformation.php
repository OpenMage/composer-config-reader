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
 * Represents the support information for a package.
 * @see \Eloquent\Composer\Configuration\Element\SupportInformationTest
 */
class SupportInformation
{
    /**
     * Construct a new support information configuration.
     *
     * @param string|null $email   The support email address.
     * @param string|null $issues  The URI of the issue tracker.
     * @param string|null $forum   The URI of the forum.
     * @param string|null $wiki    The URI of the wiki.
     * @param string|null $irc     The URI of the IRC channel.
     * @param string|null $source  The URI to the source code.
     * @param mixed       $rawData The raw data describing the support information.
     */
    public function __construct(
        private $email = null,
        private $issues = null,
        private $forum = null,
        private $wiki = null,
        private $irc = null,
        private $source = null,
        private $rawData = null,
    ) {}

    /**
     * Get the support email address.
     *
     * @return string|null The support email address.
     */
    public function email()
    {
        return $this->email;
    }

    /**
     * Get the URI of the issue tracker.
     *
     * @return string|null The URI of the issue tracker.
     */
    public function issues()
    {
        return $this->issues;
    }

    /**
     * Get the URI of the forum.
     *
     * @return string|null The URI of the forum.
     */
    public function forum()
    {
        return $this->forum;
    }

    /**
     * Get the URI of the wiki.
     *
     * @return string|null The URI of the wiki.
     */
    public function wiki()
    {
        return $this->wiki;
    }

    /**
     * Get the URI of the IRC channel.
     *
     * @return string|null The URI of the IRC channel.
     */
    public function irc()
    {
        return $this->irc;
    }

    /**
     * Get the URI to the source code.
     *
     * @return string|null The URI to the source code.
     */
    public function source()
    {
        return $this->source;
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
}
