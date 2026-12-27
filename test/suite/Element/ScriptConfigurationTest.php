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
use ReflectionObject;

final class ScriptConfigurationTest extends TestCase
{
    public function testConstructor(): void
    {
        $scripts = new ScriptConfiguration(
            ['foo', 'bar'],
            ['baz', 'qux'],
            ['doom', 'splat'],
            ['ping', 'pong'],
            ['jim', 'jam'],
            ['jom', 'jem'],
            ['pang', 'peng'],
            ['pung', 'pip'],
            ['pop', 'pap'],
            ['pep', 'pup'],
            ['mit', 'mot'],
            ['mat', 'met'],
            ['rip', 'rap'],
            ['rop', 'rep'],
            ['nip', 'nap'],
            ['nop', 'nep'],
            'mut',
        );

        self::assertSame(['foo', 'bar'], $scripts->preInstallCmd());
        self::assertSame(['baz', 'qux'], $scripts->postInstallCmd());
        self::assertSame(['doom', 'splat'], $scripts->preUpdateCmd());
        self::assertSame(['ping', 'pong'], $scripts->postUpdateCmd());
        self::assertSame(['jim', 'jam'], $scripts->preStatusCmd());
        self::assertSame(['jom', 'jem'], $scripts->postStatusCmd());
        self::assertSame(['pang', 'peng'], $scripts->prePackageInstall());
        self::assertSame(['pung', 'pip'], $scripts->postPackageInstall());
        self::assertSame(['pop', 'pap'], $scripts->prePackageUpdate());
        self::assertSame(['pep', 'pup'], $scripts->postPackageUpdate());
        self::assertSame(['mit', 'mot'], $scripts->prePackageUninstall());
        self::assertSame(['mat', 'met'], $scripts->postPackageUninstall());
        self::assertSame(['rip', 'rap'], $scripts->preAutoloadDump());
        self::assertSame(['rop', 'rep'], $scripts->postAutoloadDump());
        self::assertSame(['nip', 'nap'], $scripts->postRootPackageInstall());
        self::assertSame(['nop', 'nep'], $scripts->postCreateProjectCmd());
        self::assertSame('mut', $scripts->rawData());
    }

    public function testConstructorDefaults(): void
    {
        $scripts = new ScriptConfiguration();

        self::assertSame([], $scripts->preInstallCmd());
        self::assertSame([], $scripts->postInstallCmd());
        self::assertSame([], $scripts->preUpdateCmd());
        self::assertSame([], $scripts->postUpdateCmd());
        self::assertSame([], $scripts->preStatusCmd());
        self::assertSame([], $scripts->postStatusCmd());
        self::assertSame([], $scripts->prePackageInstall());
        self::assertSame([], $scripts->postPackageInstall());
        self::assertSame([], $scripts->prePackageUpdate());
        self::assertSame([], $scripts->postPackageUpdate());
        self::assertSame([], $scripts->prePackageUninstall());
        self::assertSame([], $scripts->postPackageUninstall());
        self::assertSame([], $scripts->preAutoloadDump());
        self::assertSame([], $scripts->postAutoloadDump());
        self::assertSame([], $scripts->postRootPackageInstall());
        self::assertSame([], $scripts->postCreateProjectCmd());
        self::assertNull($scripts->rawData());
    }

    public function testNoPublicMembers(): void
    {
        $reflector = new ReflectionObject(new ScriptConfiguration());
        foreach ($reflector->getProperties() as $property) {
            self::assertFalse($property->isPublic());
        }
    }
}
