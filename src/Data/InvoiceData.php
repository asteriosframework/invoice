<?php

declare(strict_types=1);

namespace Asterios\Invoice\Data;

use Asterios\Invoice\Model\Item;
use Asterios\Invoice\Model\Party;
use Asterios\Invoice\Model\Payment;
use Asterios\Invoice\Model\Totals;
use DateTimeImmutable;

final readonly class InvoiceData
{
    /**
     * @param list<Item> $items
     * @param array<string, mixed> $additionalData
     */
    public function __construct(
        public string $number,
        public DateTimeImmutable $issueDate,
        public Party $seller,
        public Party $buyer,
        public array $items,
        public ?DateTimeImmutable $dueDate = null,
        public ?Payment $payment = null,
        public ?Totals $totals = null,
        public ?string $buyerReference = null,
        public ?string $profile = null,
        public ?string $format = null,
        public ?string $specificationVersion = null,
        public array $additionalData = [],
    ) {
    }
}
