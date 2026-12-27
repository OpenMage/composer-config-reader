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

use PHPUnit\Framework\TestCase;

final class ProjectConfigurationTest extends TestCase
{
    public function testConstructor(): void
    {
        $config = new ProjectConfiguration(
            111,
            true,
            InstallationMethod::DIST(),
            ['ftp', 'otp'],
            ['hostA' => 'tokenA', 'hostB' => 'tokenB'],
            'vendorDir',
            'binDir',
            'cacheDir',
            'cacheFilesDir',
            'cacheRepoDir',
            'cacheVcsDir',
            222,
            333,
            false,
            'autoloaderSuffix',
            true,
            ['hostC', 'hostD'],
            false,
            VcsChangePolicy::STASH(),
            'rawData',
        );

        self::assertSame(111, $config->processTimeout());
        self::assertTrue($config->useIncludePath());
        self::assertSame(InstallationMethod::DIST(), $config->preferredInstall());
        self::assertSame(['ftp', 'otp'], $config->githubProtocols());
        self::assertSame(['hostA' => 'tokenA', 'hostB' => 'tokenB'], $config->githubOauth());
        self::assertSame('vendorDir', $config->vendorDir());
        self::assertSame('binDir', $config->binDir());
        self::assertSame('cacheDir', $config->cacheDir());
        self::assertSame('cacheFilesDir', $config->cacheFilesDir());
        self::assertSame('cacheRepoDir', $config->cacheRepoDir());
        self::assertSame('cacheVcsDir', $config->cacheVcsDir());
        self::assertSame(222, $config->cacheFilesTtl());
        self::assertSame(333, $config->cacheFilesMaxsize());
        self::assertFalse($config->prependAutoloader());
        self::assertSame('autoloaderSuffix', $config->autoloaderSuffix());
        self::assertTrue($config->optimizeAutoloader());
        self::assertSame(['hostC', 'hostD'], $config->githubDomains());
        self::assertFalse($config->notifyOnInstall());
        self::assertSame(VcsChangePolicy::STASH(), $config->discardChanges());
        self::assertSame('rawData', $config->rawData());
    }

    public function testConstructorDefaults(): void
    {
        $config = new ProjectConfiguration();

        self::assertSame(300, $config->processTimeout());
        self::assertFalse($config->useIncludePath());
        self::assertSame(InstallationMethod::AUTO(), $config->preferredInstall());
        self::assertSame(['git', 'https'], $config->githubProtocols());
        self::assertSame([], $config->githubOauth());
        self::assertSame('vendor', $config->vendorDir());
        self::assertSame('vendor/bin', $config->binDir());
        self::assertNull($config->cacheDir());
        self::assertNull($config->cacheFilesDir());
        self::assertNull($config->cacheRepoDir());
        self::assertNull($config->cacheVcsDir());
        self::assertSame(6 * 30 * 24 * 60 * 60, $config->cacheFilesTtl());
        self::assertSame(300 * 1024 * 1024, $config->cacheFilesMaxsize());
        self::assertTrue($config->prependAutoloader());
        self::assertNull($config->autoloaderSuffix());
        self::assertFalse($config->optimizeAutoloader());
        self::assertSame(['github.com'], $config->githubDomains());
        self::assertTrue($config->notifyOnInstall());
        self::assertSame(VcsChangePolicy::IGNORE(), $config->discardChanges());
        self::assertNull($config->rawData());
    }

    public function testConstructorDefaultsWithCacheDir(): void
    {
        $config = new ProjectConfiguration(
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            '/path/to/cache',
        );

        self::assertSame('/path/to/cache', $config->cacheDir());
        self::assertSame('/path/to/cache/files', $config->cacheFilesDir());
        self::assertSame('/path/to/cache/repo', $config->cacheRepoDir());
        self::assertSame('/path/to/cache/vcs', $config->cacheVcsDir());
    }
}
