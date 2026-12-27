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

namespace Eloquent\Composer\Configuration;

use PHPUnit\Framework\TestCase;

final class ObjectAccessTest extends TestCase
{
    protected function setUp(): void
    {
        $this->data = (object) [];
        $this->data->foo = 'bar';
        $this->objectAccess = new ObjectAccess($this->data);
    }

    public function testConstructor(): void
    {
        self::assertSame($this->data, $this->objectAccess->data());
    }

    public function testExists(): void
    {
        self::assertTrue($this->objectAccess->exists('foo'));
        self::assertFalse($this->objectAccess->exists('bar'));
    }

    public function testGet(): void
    {
        self::assertSame('bar', $this->objectAccess->get('foo'));
    }

    public function testGetFailure(): void
    {
        self::expectException(__NAMESPACE__ . '\Exception\UndefinedPropertyException');
        $this->objectAccess->get('bar');
    }

    public function testGetDefault(): void
    {
        self::assertSame('bar', $this->objectAccess->getDefault('foo'));
        self::assertSame('baz', $this->objectAccess->getDefault('bar', 'baz'));
        self::assertNull($this->objectAccess->getDefault('bar'));
    }
}
