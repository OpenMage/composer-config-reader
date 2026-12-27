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

final class InvalidConfigurationExceptionTest extends \PHPUnit\Framework\TestCase
{
    public function testConstructor(): void
    {
        $errors = [
            [
                'property' => 'foo',
                'message' => 'bar',
            ],
            [
                'property' => 'baz',
                'message' => 'qux',
            ],
        ];
        $previous = new Exception();
        $exception = new InvalidConfigurationException($errors, $previous);
        $expectedMessage = <<<'EOD'
The supplied Composer configuration is invalid:
  - [foo] bar
  - [baz] qux
EOD;

        self::assertSame($errors, $exception->errors());
        self::assertSame($expectedMessage, $exception->getMessage());
        self::assertSame(0, $exception->getCode());
        self::assertSame($previous, $exception->getPrevious());
    }
}
