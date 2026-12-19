<?php

declare(strict_types=1);

namespace Asterios\Invoice\Model;

final readonly class Party
{
    public function __construct(
        public string $name,
        public ?string $vatId = null,
        public ?string $taxNumber = null,
        public ?string $email = null,
        public ?string $phone = null,
        public ?Address $address = null,
        public ?string $electronicAddress = null,
        public ?string $electronicAddressScheme = null,
        public ?string $partyIdentification = null,
        public ?string $partyIdentificationScheme = null,
    ) {
    }
}
