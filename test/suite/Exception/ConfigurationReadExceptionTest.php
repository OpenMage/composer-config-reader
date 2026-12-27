<?php

declare(strict_types=1);

namespace Eloquent\Composer\Configuration\Exception;

use Exception;
use PHPUnit\Framework\TestCase;

final class ConfigurationReadExceptionTest extends TestCase
{
    public function testConstructor(): void
    {
        $path = '/foo/bar';
        $previous = new Exception();
        $exception = new ConfigurationReadException($path, $previous);
        $expectedMessage = "Unable to read Composer configuration from '/foo/bar'.";

        self::assertSame($path, $exception->path());
        self::assertSame($expectedMessage, $exception->getMessage());
        self::assertSame(0, $exception->getCode());
        self::assertSame($previous, $exception->getPrevious());
    }
}
