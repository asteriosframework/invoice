<?php

declare(strict_types=1);

namespace Asterios\Invoice\Model;

readonly class Payment
{
    public function __construct(
        public ?string $paymentMeansCode = null,
        public ?string $iban = null,
        public ?string $bic = null,
        public ?string $paymentReference = null,
        public ?string $paymentTerms = null,
    ) {
    }
}