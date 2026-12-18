<?php

declare(strict_types=1);

namespace Asterios\Invoice\Model;

readonly class Totals
{
    public function __construct(
        public string $lineTotal = '0.00',
        public string $taxExclusiveTotal = '0.00',
        public string $taxTotal = '0.00',
        public string $taxInclusiveTotal = '0.00',
        public string $payableTotal = '0.00',
    ) {
    }
}