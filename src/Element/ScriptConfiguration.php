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
 * Represents the hook scripts for a package.
 * @see \Eloquent\Composer\Configuration\Element\ScriptConfigurationTest
 */
class ScriptConfiguration
{
    /**
     * Construct a new script configuration.
     *
     * @param array<integer,string>|null $preInstallCmd          The pre-install commands.
     * @param array<integer,string>|null $postInstallCmd         The post-install commands.
     * @param array<integer,string>|null $preUpdateCmd           The pre-update commands.
     * @param array<integer,string>|null $postUpdateCmd          The post-update commands.
     * @param array<integer,string>|null $preStatusCmd           The pre-status commands.
     * @param array<integer,string>|null $postStatusCmd          The post-status commands.
     * @param array<integer,string>|null $prePackageInstall      The pre-package-install commands.
     * @param array<integer,string>|null $postPackageInstall     The post-package-install commands.
     * @param array<integer,string>|null $prePackageUpdate       The pre-package-update commands.
     * @param array<integer,string>|null $postPackageUpdate      The post-package-update commands.
     * @param array<integer,string>|null $prePackageUninstall    The pre-package-uninstall commands.
     * @param array<integer,string>|null $postPackageUninstall   The post-package-uninstall commands.
     * @param array<integer,string>|null $preAutoloadDump        The pre-autoload-dump commands.
     * @param array<integer,string>|null $postAutoloadDump       The post-autoload-dump commands.
     * @param array<integer,string>|null $postRootPackageInstall The post-root-package-install commands.
     * @param array<integer,string>|null $postCreateProjectCmd   The post-create-project commands.
     * @param mixed                      $rawData                The raw data describing the script configuration.
     */
    public function __construct(
        ?array $preInstallCmd = null,
        ?array $postInstallCmd = null,
        ?array $preUpdateCmd = null,
        ?array $postUpdateCmd = null,
        ?array $preStatusCmd = null,
        ?array $postStatusCmd = null,
        ?array $prePackageInstall = null,
        ?array $postPackageInstall = null,
        ?array $prePackageUpdate = null,
        ?array $postPackageUpdate = null,
        ?array $prePackageUninstall = null,
        ?array $postPackageUninstall = null,
        ?array $preAutoloadDump = null,
        ?array $postAutoloadDump = null,
        ?array $postRootPackageInstall = null,
        ?array $postCreateProjectCmd = null,
        $rawData = null
    ) {
        $preInstallCmd ??= [];
        $postInstallCmd ??= [];
        $preUpdateCmd ??= [];
        $postUpdateCmd ??= [];
        $preStatusCmd ??= [];
        $postStatusCmd ??= [];
        $prePackageInstall ??= [];
        $postPackageInstall ??= [];
        $prePackageUpdate ??= [];
        $postPackageUpdate ??= [];
        $prePackageUninstall ??= [];
        $postPackageUninstall ??= [];
        $preAutoloadDump ??= [];
        $postAutoloadDump ??= [];
        $postRootPackageInstall ??= [];
        $postCreateProjectCmd ??= [];

        $this->preInstallCmd = $preInstallCmd;
        $this->postInstallCmd = $postInstallCmd;
        $this->preUpdateCmd = $preUpdateCmd;
        $this->postUpdateCmd = $postUpdateCmd;
        $this->preStatusCmd = $preStatusCmd;
        $this->postStatusCmd = $postStatusCmd;
        $this->prePackageInstall = $prePackageInstall;
        $this->postPackageInstall = $postPackageInstall;
        $this->prePackageUpdate = $prePackageUpdate;
        $this->postPackageUpdate = $postPackageUpdate;
        $this->prePackageUninstall = $prePackageUninstall;
        $this->postPackageUninstall = $postPackageUninstall;
        $this->preAutoloadDump = $preAutoloadDump;
        $this->postAutoloadDump = $postAutoloadDump;
        $this->postRootPackageInstall = $postRootPackageInstall;
        $this->postCreateProjectCmd = $postCreateProjectCmd;
        $this->rawData = $rawData;
    }

    /**
     * Get the pre-install commands.
     *
     * @return array<integer,string> The pre-install commands.
     */
    public function preInstallCmd(): array
    {
        return $this->preInstallCmd;
    }

    /**
     * Get the post-install commands.
     *
     * @return array<integer,string> The post-install commands.
     */
    public function postInstallCmd(): array
    {
        return $this->postInstallCmd;
    }

    /**
     * Get the pre-update commands.
     *
     * @return array<integer,string> The pre-update commands.
     */
    public function preUpdateCmd(): array
    {
        return $this->preUpdateCmd;
    }

    /**
     * Get the post-update commands.
     *
     * @return array<integer,string> The post-update commands.
     */
    public function postUpdateCmd(): array
    {
        return $this->postUpdateCmd;
    }

    /**
     * Get the pre-status commands.
     *
     * @return array<integer,string> The pre-status commands.
     */
    public function preStatusCmd(): array
    {
        return $this->preStatusCmd;
    }

    /**
     * Get the post-status commands.
     *
     * @return array<integer,string> The post-status commands.
     */
    public function postStatusCmd(): array
    {
        return $this->postStatusCmd;
    }

    /**
     * Get the pre-package-install commands.
     *
     * @return array<integer,string> The pre-package-install commands.
     */
    public function prePackageInstall(): array
    {
        return $this->prePackageInstall;
    }

    /**
     * Get the post-package-install commands.
     *
     * @return array<integer,string> The post-package-install commands.
     */
    public function postPackageInstall(): array
    {
        return $this->postPackageInstall;
    }

    /**
     * Get the pre-package-update commands.
     *
     * @return array<integer,string> The pre-package-update commands.
     */
    public function prePackageUpdate(): array
    {
        return $this->prePackageUpdate;
    }

    /**
     * Get the post-package-update commands.
     *
     * @return array<integer,string> The post-package-update commands.
     */
    public function postPackageUpdate(): array
    {
        return $this->postPackageUpdate;
    }

    /**
     * Get the pre-package-uninstall commands.
     *
     * @return array<integer,string> The pre-package-uninstall commands.
     */
    public function prePackageUninstall(): array
    {
        return $this->prePackageUninstall;
    }

    /**
     * Get the post-package-uninstall commands.
     *
     * @return array<integer,string> The post-package-uninstall commands.
     */
    public function postPackageUninstall(): array
    {
        return $this->postPackageUninstall;
    }

    /**
     * Get the pre-autoload-dump commands.
     *
     * @return array<integer,string> The pre-autoload-dump commands.
     */
    public function preAutoloadDump(): array
    {
        return $this->preAutoloadDump;
    }

    /**
     * Get the post-autoload-dump commands.
     *
     * @return array<integer,string> The post-autoload-dump commands.
     */
    public function postAutoloadDump(): array
    {
        return $this->postAutoloadDump;
    }

    /**
     * Get the post-root-package-install commands.
     *
     * @return array<integer,string> The post-root-package-install commands.
     */
    public function postRootPackageInstall(): array
    {
        return $this->postRootPackageInstall;
    }

    /**
     * Get the post-create-project commands.
     *
     * @return array<integer,string> The post-create-project commands.
     */
    public function postCreateProjectCmd(): array
    {
        return $this->postCreateProjectCmd;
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

    private readonly ?array $preInstallCmd;
    private readonly ?array $postInstallCmd;
    private readonly ?array $preUpdateCmd;
    private readonly ?array $postUpdateCmd;
    private readonly ?array $preStatusCmd;
    private readonly ?array $postStatusCmd;
    private readonly ?array $prePackageInstall;
    private readonly ?array $postPackageInstall;
    private readonly ?array $prePackageUpdate;
    private readonly ?array $postPackageUpdate;
    private readonly ?array $prePackageUninstall;
    private readonly ?array $postPackageUninstall;
    private readonly ?array $preAutoloadDump;
    private readonly ?array $postAutoloadDump;
    private readonly ?array $postRootPackageInstall;
    private readonly ?array $postCreateProjectCmd;
    private $rawData;
}
