<?php

declare(strict_types=1);

namespace Eloquent\Composer\Configuration\Element;

/**
 * Represents a package repository.
 * @see \Eloquent\Composer\Configuration\Element\PackageRepositoryTest
 */
class PackageRepository extends AbstractRepository
{
    /**
     * Construct a new package repository.
     *
     * @param array                    $packageData The raw package data.
     * @param array<string,mixed>|null $options     The repository options.
     * @param mixed                    $rawData     The raw data describing the repository.
     */
    public function __construct(
        private readonly array $packageData,
        ?array $options = null,
        $rawData = null
    ) {
        parent::__construct(
            'package',
            $options,
            $rawData,
        );
    }

    /**
     * Get the raw package data.
     *
     * @return array The raw package data.
     */
    public function packageData(): array
    {
        return $this->packageData;
    }
}
