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

final class AuthorTest extends TestCase
{
    public function testConstructor(): void
    {
        $author = new Author(
            'foo',
            'bar',
            'baz',
            'qux',
            'doom',
        );

        self::assertSame('foo', $author->name());
        self::assertSame('bar', $author->email());
        self::assertSame('baz', $author->homepage());
        self::assertSame('qux', $author->role());
        self::assertSame('doom', $author->rawData());
    }

    public function testConstructorDefaults(): void
    {
        $author = new Author(
            'foo',
        );

        self::assertNull($author->email());
        self::assertNull($author->homepage());
        self::assertNull($author->role());
        self::assertNull($author->rawData());
    }

    public function testNoPublicMembers(): void
    {
        $reflector = new ReflectionObject(new Author('foo'));
        foreach ($reflector->getProperties() as $property) {
            self::assertFalse($property->isPublic());
        }
    }
}
