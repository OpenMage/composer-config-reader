<?php

declare(strict_types=1);

namespace Eloquent\Composer\Configuration\Element;

use PHPUnit\Framework\TestCase;
use ReflectionObject;

final class PackagistRepositoryTest extends TestCase
{
    public function testConstructor(): void
    {
        $repository = new PackagistRepository(false, 'foo');

        self::assertSame('', $repository->type());
        self::assertFalse($repository->isEnabled());
        self::assertSame('foo', $repository->rawData());
    }

    public function testConstructorDefaults(): void
    {
        $repository = new PackagistRepository(true);

        self::assertNull($repository->rawData());
    }

    public function testNoPublicMembers(): void
    {
        $reflector = new ReflectionObject(new PackagistRepository(false));

        foreach ($reflector->getProperties() as $property) {
            self::assertFalse($property->isPublic());
        }
    }
}
