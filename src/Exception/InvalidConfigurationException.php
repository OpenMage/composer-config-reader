<?php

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

/**
 * The configuration is invalid.
 * @see \Eloquent\Composer\Configuration\Exception\InvalidConfigurationExceptionTest
 */
final class InvalidConfigurationException extends Exception implements
    ConfigurationExceptionInterface
{
    /**
     * Construct a new invalid configuration exception.
     *
     * @param array<integer,array<integer,string>> $errors   The errors in the configuration.
     * @param Exception|null                       $previous The cause, if available.
     */
    public function __construct(private readonly array $errors, ?Exception $previous = null)
    {
        parent::__construct($this->buildMessage($this->errors), 0, $previous);
    }

    /**
     * Get the errors in the configuration.
     *
     * @return array<integer,array<integer,string>> The configuration errors.
     */
    public function errors(): array
    {
        return $this->errors;
    }

    /**
     * Build the exception message.
     *
     * @param array<integer,array<integer,string>> $errors The errors in the configuration.
     *
     * @return string The exception message.
     */
    private function buildMessage(array $errors): string
    {
        $errorList = [];
        foreach ($errors as $error) {
            $errorList[] = sprintf(
                '  - [%s] %s',
                $error['property'],
                $error['message'],
            );
        }

        return sprintf(
            "The supplied Composer configuration is invalid:\n%s",
            implode("\n", $errorList),
        );
    }
}
