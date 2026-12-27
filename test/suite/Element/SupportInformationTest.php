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

final class SupportInformationTest extends TestCase
{
    public function testConstructor(): void
    {
        $repository = new SupportInformation(
            'foo',
            'bar',
            'baz',
            'qux',
            'doom',
            'splat',
            'ping',
        );

        self::assertSame('foo', $repository->email());
        self::assertSame('bar', $repository->issues());
        self::assertSame('baz', $repository->forum());
        self::assertSame('qux', $repository->wiki());
        self::assertSame('doom', $repository->irc());
        self::assertSame('splat', $repository->source());
        self::assertSame('ping', $repository->rawData());
    }

    public function testConstructorDefaults(): void
    {
        $repository = new SupportInformation();

        self::assertNull($repository->email());
        self::assertNull($repository->issues());
        self::assertNull($repository->forum());
        self::assertNull($repository->wiki());
        self::assertNull($repository->irc());
        self::assertNull($repository->source());
        self::assertNull($repository->rawData());
    }

    public function testNoPublicMembers(): void
    {
        $reflector = new ReflectionObject(new SupportInformation());
        foreach ($reflector->getProperties() as $property) {
            self::assertFalse($property->isPublic());
        }
    }
}
