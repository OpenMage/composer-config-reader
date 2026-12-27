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

final class ArchiveConfigurationTest extends TestCase
{
    public function testConstructor(): void
    {
        $archive = new ArchiveConfiguration(
            ['foo', 'bar'],
            'baz',
        );

        self::assertSame(['foo', 'bar'], $archive->exclude());
        self::assertSame('baz', $archive->rawData());
    }

    public function testConstructorDefaults(): void
    {
        $archive = new ArchiveConfiguration();

        self::assertSame([], $archive->exclude());
        self::assertNull($archive->rawData());
    }

    public function testNoPublicMembers(): void
    {
        $reflector = new ReflectionObject(new ArchiveConfiguration());
        foreach ($reflector->getProperties() as $property) {
            self::assertFalse($property->isPublic());
        }
    }
}
