<?php

declare(strict_types=1);

namespace Asterios\Invoice\Calculation;

final readonly class TaxSummary
{
    public function __construct(
        public string $category,
        public ?string $rate,
        public string $taxableAmount,
        public string $taxAmount,
        public ?string $exemptionReasonCode = null,
        public ?string $exemptionReason = null,
    ) {
    }
}
