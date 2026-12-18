<?php

declare(strict_types=1);

namespace Asterios\Invoice\Model;

readonly class Item
{
    public function __construct(
        public string $description,
        public string $quantity,
        public string $unitPrice,
        public Tax $tax,
    ) {
    }
}