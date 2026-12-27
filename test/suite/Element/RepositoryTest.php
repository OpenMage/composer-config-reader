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

final class RepositoryTest extends TestCase
{
    public function testConstructor(): void
    {
        $repository = new Repository(
            'foo',
            'bar',
            ['baz' => 'qux'],
            'doom',
        );

        self::assertSame('foo', $repository->type());
        self::assertSame('bar', $repository->uri());
        self::assertSame(['baz' => 'qux'], $repository->options());
        self::assertSame('doom', $repository->rawData());
    }

    public function testConstructorDefaults(): void
    {
        $repository = new Repository(
            'foo',
        );

        self::assertNull($repository->uri());
        self::assertSame([], $repository->options());
        self::assertNull($repository->rawData());
    }

    public function testNoPublicMembers(): void
    {
        $reflector = new ReflectionObject(new Repository('foo'));
        foreach ($reflector->getProperties() as $property) {
            self::assertFalse($property->isPublic());
        }
    }
}
