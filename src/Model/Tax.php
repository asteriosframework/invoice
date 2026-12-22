<?php

declare(strict_types=1);

namespace Asterios\Invoice\Model;

readonly class Tax
{
    public function __construct(
        public string $category,
        public ?string $rate,
        public ?string $exemptionReasonCode = null,
        public ?string $exemptionReason = null,
    ) {
    }
}
