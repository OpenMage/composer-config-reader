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

final class InvalidJsonExceptionTest extends \PHPUnit\Framework\TestCase
{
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
