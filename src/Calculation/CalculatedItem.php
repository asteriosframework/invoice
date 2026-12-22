<?php

declare(strict_types=1);

namespace Asterios\Invoice\Calculation;

use Asterios\Invoice\Model\Item;

final readonly class CalculatedItem
{
    public function __construct(
        public Item $item,
        public string $lineNetAmount,
    ) {
    }
}