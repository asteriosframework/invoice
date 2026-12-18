<?php

declare(strict_types=1);

namespace Asterios\Invoice\Model;

readonly class Party
{
    public function __construct(
        public string $name,
        public ?string $vatId = null,
        public ?string $taxNumber = null,
        public ?string $email = null,
        public ?string $phone = null,
    ) {
    }
}