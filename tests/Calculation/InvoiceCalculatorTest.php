<?php

declare(strict_types=1);

use Asterios\Invoice\Calculation\InvoiceCalculator;
use Asterios\Invoice\Model\Item;
use Asterios\Invoice\Model\Tax;

beforeEach(function (): void {
    $this->calculator = new InvoiceCalculator();
});

it('calculates a single item with standard VAT', function (): void {
    $item = new Item(
        description: 'Product',
        quantity: '2',
        unitPrice: '10.00',
        tax: new Tax(category: 'S', rate: '19.00'),
    );

    $result = $this->calculator->calculate([$item]);

    expect($result->items)
        ->toHaveCount(1)
        ->and($result->items[0]->lineNetAmount)
        ->toBe('20')
        ->and($result->taxSummaries)
        ->toHaveCount(1)
        ->and($result->taxSummaries[0]->taxableAmount)
        ->toBe('20.00')
        ->and($result->taxSummaries[0]->taxAmount)
        ->toBe('3.80')
        ->and($result->totals->lineTotal)
        ->toBe('20.00')
        ->and($result->totals->taxExclusiveTotal)
        ->toBe('20.00')
        ->and($result->totals->taxTotal)
        ->toBe('3.80')
        ->and($result->totals->taxInclusiveTotal)
        ->toBe('23.80')
        ->and($result->totals->payableTotal)
        ->toBe('23.80');
});

it('groups items with the same tax category and rate', function (): void {
    $items = [
        new Item(
            description: 'Product A',
            quantity: '2',
            unitPrice: '10.00',
            tax: new Tax(category: 'S', rate: '19.00'),
        ),
        new Item(
            description: 'Product B',
            quantity: '3',
            unitPrice: '5.00',
            tax: new Tax(category: 'S', rate: '19.00'),
        ),
    ];

    $result = $this->calculator->calculate($items);

    expect($result->items)
        ->toHaveCount(2)
        ->and($result->taxSummaries)
        ->toHaveCount(1)
        ->and($result->taxSummaries[0]->taxableAmount)
        ->toBe('35.00')
        ->and($result->taxSummaries[0]->taxAmount)
        ->toBe('6.65')
        ->and($result->totals->taxExclusiveTotal)
        ->toBe('35.00')
        ->and($result->totals->taxTotal)
        ->toBe('6.65')
        ->and($result->totals->taxInclusiveTotal)
        ->toBe('41.65');
});

it('calculates different tax rates separately', function (): void {
    $items = [
        new Item(
            description: 'Standard VAT',
            quantity: '1',
            unitPrice: '100.00',
            tax: new Tax(category: 'S', rate: '19.00'),
        ),
        new Item(
            description: 'Reduced VAT',
            quantity: '1',
            unitPrice: '100.00',
            tax: new Tax(category: 'S', rate: '7.00'),
        ),
    ];

    $result = $this->calculator->calculate($items);

    expect($result->taxSummaries)
        ->toHaveCount(2)
        ->and($result->totals->taxExclusiveTotal)
        ->toBe('200.00')
        ->and($result->totals->taxTotal)
        ->toBe('26.00')
        ->and($result->totals->taxInclusiveTotal)
        ->toBe('226.00');
});

it('rounds line net amounts to two decimal places', function (): void {
    $item = new Item(
        description: 'Fractional product',
        quantity: '3',
        unitPrice: '0.335',
        tax: new Tax(category: 'S', rate: '19.00'),
    );

    $result = $this->calculator->calculate([$item]);

    expect($result->items[0]->lineNetAmount)
        ->toBe('1.01')
        ->and($result->totals->taxExclusiveTotal)
        ->toBe('1.01')
        ->and($result->totals->taxTotal)
        ->toBe('0.19')
        ->and($result->totals->taxInclusiveTotal)
        ->toBe('1.20');
});

it('calculates VAT on the grouped taxable amount instead of summing rounded line VAT', function (): void {
    $items = [
        new Item(
            description: 'Item A',
            quantity: '1',
            unitPrice: '0.05',
            tax: new Tax(category: 'S', rate: '19.00'),
        ),
        new Item(
            description: 'Item B',
            quantity: '1',
            unitPrice: '0.05',
            tax: new Tax(category: 'S', rate: '19.00'),
        ),
        new Item(
            description: 'Item C',
            quantity: '1',
            unitPrice: '0.05',
            tax: new Tax(category: 'S', rate: '19.00'),
        ),
    ];

    $result = $this->calculator->calculate($items);

    expect($result->taxSummaries)
        ->toHaveCount(1)
        ->and($result->taxSummaries[0]->taxableAmount)
        ->toBe('0.15')
        ->and($result->taxSummaries[0]->taxAmount)
        ->toBe('0.03');
});

it('returns zero totals for an empty item list', function (): void {
    $result = $this->calculator->calculate([]);

    expect($result->items)
        ->toBe([])
        ->and($result->taxSummaries)
        ->toBe([])
        ->and($result->totals->lineTotal)
        ->toBe('0.00')
        ->and($result->totals->taxExclusiveTotal)
        ->toBe('0.00')
        ->and($result->totals->taxTotal)
        ->toBe('0.00')
        ->and($result->totals->taxInclusiveTotal)
        ->toBe('0.00')
        ->and($result->totals->payableTotal)
        ->toBe('0.00');
});
