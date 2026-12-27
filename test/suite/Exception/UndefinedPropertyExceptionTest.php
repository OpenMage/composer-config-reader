<?php

declare(strict_types=1);

namespace Eloquent\Composer\Configuration\Exception;

use Exception;
use PHPUnit\Framework\TestCase;

final class UndefinedPropertyExceptionTest extends TestCase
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
