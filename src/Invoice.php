<?php

declare(strict_types=1);

namespace Asterios\Invoice;

use Asterios\Invoice\Model\Item;
use Asterios\Invoice\Model\Party;
use Asterios\Invoice\Model\Payment;
use Asterios\Invoice\Model\Totals;

final class Invoice
{
    /**
     * @param list<Item> $items
     */
    public function __construct(
        public readonly string $number,
        public readonly \DateTimeImmutable $issueDate,
        public readonly Party $seller,
        public readonly Party $buyer,
        public readonly array $items = [],
        public readonly ?\DateTimeImmutable $dueDate = null,
        public readonly ?Payment $payment = null,
        public readonly ?Totals $totals = null,
    ) {
    }
}