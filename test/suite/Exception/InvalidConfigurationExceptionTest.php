<?php

declare(strict_types=1);

namespace Eloquent\Composer\Configuration\Exception;

use Exception;
use PHPUnit\Framework\TestCase;

final class InvalidConfigurationExceptionTest extends TestCase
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
