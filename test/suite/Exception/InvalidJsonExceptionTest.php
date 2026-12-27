<?php

declare(strict_types=1);

namespace Eloquent\Composer\Configuration\Exception;

use Exception;
use PHPUnit\Framework\TestCase;

final class InvalidJsonExceptionTest extends TestCase
{
    /**
     * @return array{array{string, int}, array{string, int}, array{string, int}, array{string, int}, array{string, int}, array{string, string}}
     */
    public static function exceptionData(): array
    {
        return [
            [
                "Invalid JSON in Composer configuration at '/foo/bar': The maximum stack depth has been exceeded.",
                JSON_ERROR_DEPTH,
            ],
            [
                "Invalid JSON in Composer configuration at '/foo/bar': Invalid or malformed JSON.",
                JSON_ERROR_STATE_MISMATCH,
            ],
            [
                "Invalid JSON in Composer configuration at '/foo/bar': Control character error, possibly incorrectly encoded.",
                JSON_ERROR_CTRL_CHAR,
            ],
            [
                "Invalid JSON in Composer configuration at '/foo/bar': Syntax error.",
                JSON_ERROR_SYNTAX,
            ],
            [
                "Invalid JSON in Composer configuration at '/foo/bar': Malformed UTF-8 characters, possibly incorrectly encoded.",
                JSON_ERROR_UTF8,
            ],
            [
                "Invalid JSON in Composer configuration at '/foo/bar': Unknown error.",
                'baz',
            ],
        ];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('exceptionData')]
    public function testConstructor(string $expectedMessage, int|string $jsonErrorCode): void
    {
        $path = '/foo/bar';
        $previous = new Exception();
        $exception = new InvalidJsonException($path, $jsonErrorCode, $previous);

        self::assertSame($path, $exception->path());
        self::assertSame($jsonErrorCode, $exception->jsonErrorCode());
        self::assertSame($expectedMessage, $exception->getMessage());
        self::assertSame(0, $exception->getCode());
        self::assertSame($previous, $exception->getPrevious());
    }
}
