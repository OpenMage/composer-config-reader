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

namespace Eloquent\Composer\Configuration\Exception;

use Exception;
use PHPUnit_Framework_TestCase;

final class UndefinedPropertyExceptionTest extends \PHPUnit\Framework\TestCase
{
    public function testConstructor(): void
    {
        $previous = new Exception();
        $exception = new UndefinedPropertyException('foo', $previous);
        $expectedMessage = "Undefined property 'foo' in Composer configuration.";

        self::assertSame('foo', $exception->property());
        self::assertSame($expectedMessage, $exception->getMessage());
        self::assertSame(0, $exception->getCode());
        self::assertSame($previous, $exception->getPrevious());
    }
}
