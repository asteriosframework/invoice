<?php

declare(strict_types=1);

namespace Asterios\Invoice\Builder;

use Asterios\Invoice\Data\InvoiceData;
use Asterios\Invoice\Exception\InvoiceBuilderException;
use Asterios\Invoice\Factory\InvoiceFactory;
use Asterios\Invoice\Invoice;
use Asterios\Invoice\Model\Item;
use Asterios\Invoice\Model\Party;
use Asterios\Invoice\Model\Payment;
use Asterios\Invoice\Model\Totals;
use DateTimeImmutable;

final class InvoiceBuilder
{
    private ?string $number = null;

    private ?DateTimeImmutable $issueDate = null;

    private ?Party $seller = null;

    private ?Party $buyer = null;

    /** @var list<Item> */
    private array $items = [];

    private ?DateTimeImmutable $dueDate = null;

    private ?Payment $payment = null;

    private ?Totals $totals = null;

    private ?string $buyerReference = null;

    private ?string $profile = null;

    private ?string $format = null;

    private ?string $specificationVersion = null;

    /** @var array<string, mixed> */
    private array $additionalData = [];

    public static function create(): self
    {
        return new self();
    }

    public function build(): Invoice
    {
        if ($this->number === null || $this->issueDate === null || $this->seller === null || $this->buyer === null)
        {
            $missingFields = [];

            if ($this->number === null)
            {
                $missingFields[] = 'number';
            }

            if ($this->issueDate === null)
            {
                $missingFields[] = 'issueDate';
            }

            if ($this->seller === null)
            {
                $missingFields[] = 'seller';
            }

            if ($this->buyer === null)
            {
                $missingFields[] = 'buyer';
            }

            throw new InvoiceBuilderException(sprintf('Cannot build invoice. Missing required fields: %s.', implode(', ', $missingFields),),);
        }

        $data = new InvoiceData(
            number: $this->number,
            issueDate: $this->issueDate,
            seller: $this->seller,
            buyer: $this->buyer,
            items: $this->items,
            dueDate: $this->dueDate,
            payment: $this->payment,
            totals: $this->totals,
            buyerReference: $this->buyerReference,
            profile: $this->profile,
            format: $this->format,
            specificationVersion: $this->specificationVersion,
            additionalData: $this->additionalData,
        );

        return (new InvoiceFactory())->createFromData($data);
    }

    public function number(string $number): self
    {
        $this->number = $number;

        return $this;
    }

    public function issueDate(DateTimeImmutable $issueDate): self
    {
        $this->issueDate = $issueDate;

        return $this;
    }

    public function seller(Party $seller): self
    {
        $this->seller = $seller;

        return $this;
    }

    public function buyer(Party $buyer): self
    {
        $this->buyer = $buyer;

        return $this;
    }

    public function addItem(Item $item): self
    {
        $this->items[] = $item;

        return $this;
    }

    public function dueDate(DateTimeImmutable $dueDate): self
    {
        $this->dueDate = $dueDate;

        return $this;
    }

    public function payment(Payment $payment): self
    {
        $this->payment = $payment;

        return $this;
    }

    public function totals(Totals $totals): self
    {
        $this->totals = $totals;

        return $this;
    }

    public function buyerReference(string $buyerReference): self
    {
        $this->buyerReference = $buyerReference;

        return $this;
    }

    public function profile(string $profile): self
    {
        $this->profile = $profile;

        return $this;
    }

    public function format(string $format): self
    {
        $this->format = $format;

        return $this;
    }

    public function specificationVersion(string $specificationVersion): self
    {
        $this->specificationVersion = $specificationVersion;

        return $this;
    }

    /**
     * @param array<string, mixed> $additionalData
     */
    public function additionalData(array $additionalData): self
    {
        $this->additionalData = $additionalData;

        return $this;
    }
}