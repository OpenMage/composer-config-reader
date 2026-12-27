<?php

declare(strict_types=1);

namespace Eloquent\Composer\Configuration;

use Eloquent\Composer\Configuration\Exception\UndefinedPropertyException;
use PHPUnit\Framework\TestCase;

final class ObjectAccessTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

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
        self::expectException(UndefinedPropertyException::class);
        $this->objectAccess->get('bar');
    }

    public function testGetDefault(): void
    {
        self::assertSame('bar', $this->objectAccess->getDefault('foo'));
        self::assertSame('baz', $this->objectAccess->getDefault('bar', 'baz'));
        self::assertNull($this->objectAccess->getDefault('bar'));
    }
}
