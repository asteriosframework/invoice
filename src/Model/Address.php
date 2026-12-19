<?php

declare(strict_types=1);

namespace Asterios\Invoice\Model;

final readonly class Address
{
    public function __construct(
        public ?string $street = null,
        public ?string $additionalAddressLine = null,
        public ?string $postalCode = null,
        public ?string $city = null,
        public ?string $countrySubdivision = null,
        public ?string $countryCode = null,
    ) {
    }
}
