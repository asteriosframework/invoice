<?php

declare(strict_types=1);

namespace Asterios\Invoice\Calculation;

use Asterios\Invoice\Model\Totals;

final readonly class CalculationResult
{
    public function __construct(
        /** @var list<CalculatedItem> */
        public array $items,

        /** @var list<TaxSummary> */
        public array $taxSummaries,

        public Totals $totals,
    ) {
    }
}