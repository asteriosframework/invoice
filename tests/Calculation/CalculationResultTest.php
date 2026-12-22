<?php

declare(strict_types=1);

use Asterios\Invoice\Calculation\CalculatedItem;
use Asterios\Invoice\Calculation\CalculationResult;
use Asterios\Invoice\Calculation\TaxSummary;
use Asterios\Invoice\Model\Item;
use Asterios\Invoice\Model\Tax;
use Asterios\Invoice\Model\Totals;

it('stores calculated items tax summaries and totals', function (): void {
    $item = new Item(
        description: 'Pens',
        quantity: '25',
        unitPrice: '5.69',
        tax: new Tax(
            category: 'S',
            rate: '25.00',
        ),
    );

    $calculatedItem = new CalculatedItem(
        item: $item,
        lineNetAmount: '142.25',
    );

    $taxSummary = new TaxSummary(
        category: 'S',
        rate: '25.00',
        taxableAmount: '142.25',
        taxAmount: '35.56',
    );

    $totals = new Totals(
        lineTotal: '142.25',
        taxExclusiveTotal: '142.25',
        taxTotal: '35.56',
        taxInclusiveTotal: '177.81',
        payableTotal: '177.81',
    );

    $result = new CalculationResult(
        items: [$calculatedItem],
        taxSummaries: [$taxSummary],
        totals: $totals,
    );

    expect($result->items)->toBe([$calculatedItem])
        ->and($result->taxSummaries)->toBe([$taxSummary])
        ->and($result->totals)->toBe($totals);
});