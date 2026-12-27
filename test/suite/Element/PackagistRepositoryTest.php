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
