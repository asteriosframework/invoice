<?php

declare(strict_types=1);

use Asterios\Invoice\Calculation\InvoiceCalculator;
use Asterios\Invoice\Exception\InvoiceTaxCalculationException;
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

it('calculates zero tax for exempt items', function (): void {
    $item = new Item(
        description: 'Exempt product',
        quantity: '1',
        unitPrice: '100.00',
        tax: new Tax(
            category: 'E',
            rate: '0.00',
            exemptionReasonCode: 'VATEX-EU-132',
            exemptionReason: 'Exempt from VAT',
        ),
    );

    $result = $this->calculator->calculate([$item]);

    expect($result->taxSummaries)
        ->toHaveCount(1)
        ->and($result->taxSummaries[0]->category)
        ->toBe('E')
        ->and($result->taxSummaries[0]->taxableAmount)
        ->toBe('100.00')
        ->and($result->taxSummaries[0]->taxAmount)
        ->toBe('0.00')
        ->and($result->totals->taxExclusiveTotal)
        ->toBe('100.00')
        ->and($result->totals->taxTotal)
        ->toBe('0.00')
        ->and($result->totals->taxInclusiveTotal)
        ->toBe('100.00');
});

it('calculates zero tax for reverse charge items', function (): void {
    $item = new Item(
        description: 'Reverse charge service',
        quantity: '1',
        unitPrice: '500.00',
        tax: new Tax(
            category: 'AE',
            rate: '0.00',
            exemptionReason: 'Reverse charge applies',
        ),
    );

    $result = $this->calculator->calculate([$item]);

    expect($result->taxSummaries)
        ->toHaveCount(1)
        ->and($result->taxSummaries[0]->category)
        ->toBe('AE')
        ->and($result->taxSummaries[0]->taxAmount)
        ->toBe('0.00')
        ->and($result->totals->taxTotal)
        ->toBe('0.00')
        ->and($result->totals->payableTotal)
        ->toBe('500.00');
});

it('keeps different zero-tax categories in separate tax groups', function (): void {
    $items = [
        new Item(
            description: 'Exempt product',
            quantity: '1',
            unitPrice: '100.00',
            tax: new Tax(category: 'E', rate: '0.00'),
        ),
        new Item(
            description: 'Reverse charge service',
            quantity: '1',
            unitPrice: '200.00',
            tax: new Tax(category: 'AE', rate: '0.00'),
        ),
    ];

    $result = $this->calculator->calculate($items);

    expect($result->taxSummaries)
        ->toHaveCount(2)
        ->and($result->taxSummaries[0]->category)
        ->toBe('E')
        ->and($result->taxSummaries[1]->category)
        ->toBe('AE')
        ->and($result->totals->taxExclusiveTotal)
        ->toBe('300.00')
        ->and($result->totals->taxTotal)
        ->toBe('0.00')
        ->and($result->totals->taxInclusiveTotal)
        ->toBe('300.00');
});

it('calculates zero tax for supported zero-tax categories', function (string $category): void {
    $item = new Item(
        description: 'Zero-tax category item',
        quantity: '2',
        unitPrice: '50.00',
        tax: new Tax(category: $category, rate: '0.00'),
    );

    $result = $this->calculator->calculate([$item]);

    expect($result->taxSummaries)
        ->toHaveCount(1)
        ->and($result->taxSummaries[0]->category)
        ->toBe($category)
        ->and($result->taxSummaries[0]->taxableAmount)
        ->toBe('100.00')
        ->and($result->taxSummaries[0]->taxAmount)
        ->toBe('0.00')
        ->and($result->totals->taxExclusiveTotal)
        ->toBe('100.00')
        ->and($result->totals->taxTotal)
        ->toBe('0.00')
        ->and($result->totals->taxInclusiveTotal)
        ->toBe('100.00');
})->with([
    'zero-rated' => 'Z',
    'exempt' => 'E',
    'reverse charge' => 'AE',
    'export outside EU' => 'G',
    'intra-community supply' => 'K',
]);

it('throws an exception for an unsupported tax category', function (): void {
    $item = new Item(
        description: 'Unsupported tax category item',
        quantity: '1',
        unitPrice: '100.00',
        tax: new Tax(category: 'XX', rate: '0.00'),
    );

    expect(fn() => $this->calculator->calculate([$item]))
        ->toThrow(InvoiceTaxCalculationException::class);
});

it('throws when standard VAT has a zero rate', function (): void {
    $item = new Item(
        description: 'Invalid standard VAT item',
        quantity: '1',
        unitPrice: '100.00',
        tax: new Tax(category: 'S', rate: '0.00'),
    );

    expect(fn() => $this->calculator->calculate([$item]))
        ->toThrow(InvoiceTaxCalculationException::class);
});

it('throws when a zero-tax category has a non-zero rate', function (string $category): void {
    $item = new Item(
        description: 'Invalid zero-tax item',
        quantity: '1',
        unitPrice: '100.00',
        tax: new Tax(category: $category, rate: '19.00'),
    );

    expect(fn() => $this->calculator->calculate([$item]))
        ->toThrow(InvoiceTaxCalculationException::class);
})->with([
    'zero-rated' => 'Z',
    'exempt' => 'E',
    'reverse charge' => 'AE',
    'export outside EU' => 'G',
    'intra-community supply' => 'K',
]);

it('calculates zero tax for not subject to VAT category without a rate', function (): void {
    $item = new Item(
        description: 'Not subject to VAT',
        quantity: '1',
        unitPrice: '100.00',
        tax: new Tax(category: 'O', rate: null),
    );

    $result = $this->calculator->calculate([$item]);

    expect($result->taxSummaries)
        ->toHaveCount(1)
        ->and($result->taxSummaries[0]->category)
        ->toBe('O')
        ->and($result->taxSummaries[0]->rate)
        ->toBeNull()
        ->and($result->taxSummaries[0]->taxAmount)
        ->toBe('0.00')
        ->and($result->totals->taxInclusiveTotal)
        ->toBe('100.00');
});

it('throws when not subject to VAT category has a rate', function (): void {
    $item = new Item(
        description: 'Invalid not subject to VAT item',
        quantity: '1',
        unitPrice: '100.00',
        tax: new Tax(category: 'O', rate: '0.00'),
    );

    expect(fn() => $this->calculator->calculate([$item]))
        ->toThrow(\Asterios\Invoice\Exception\InvoiceTaxCalculationException::class);
});

it('groups equivalent tax rate representations together', function (): void {
    $items = [
        new Item(
            description: 'Product A',
            quantity: '1',
            unitPrice: '100.00',
            tax: new Tax(category: 'S', rate: '19'),
        ),
        new Item(
            description: 'Product B',
            quantity: '1',
            unitPrice: '100.00',
            tax: new Tax(category: 'S', rate: '19.0'),
        ),
        new Item(
            description: 'Product C',
            quantity: '1',
            unitPrice: '100.00',
            tax: new Tax(category: 'S', rate: '19.00'),
        ),
    ];

    $result = $this->calculator->calculate($items);

    expect($result->taxSummaries)
        ->toHaveCount(1)
        ->and($result->taxSummaries[0]->category)
        ->toBe('S')
        ->and($result->taxSummaries[0]->rate)
        ->toBe('19.00')
        ->and($result->taxSummaries[0]->taxableAmount)
        ->toBe('300.00')
        ->and($result->taxSummaries[0]->taxAmount)
        ->toBe('57.00')
        ->and($result->totals->taxInclusiveTotal)
        ->toBe('357.00');
});

it('keeps tax groups with different exemption reasons separate', function (): void {
    $items = [
        new Item(
            description: 'Exempt product A',
            quantity: '1',
            unitPrice: '100.00',
            tax: new Tax(
                category: 'E',
                rate: '0.00',
                exemptionReasonCode: 'VATEX-EU-132',
                exemptionReason: 'Exempt under article 132',
            ),
        ),
        new Item(
            description: 'Exempt product B',
            quantity: '1',
            unitPrice: '200.00',
            tax: new Tax(
                category: 'E',
                rate: '0.00',
                exemptionReasonCode: 'VATEX-EU-135',
                exemptionReason: 'Exempt under article 135',
            ),
        ),
    ];

    $result = $this->calculator->calculate($items);

    expect($result->taxSummaries)
        ->toHaveCount(2)
        ->and($result->taxSummaries[0]->exemptionReasonCode)
        ->toBe('VATEX-EU-132')
        ->and($result->taxSummaries[1]->exemptionReasonCode)
        ->toBe('VATEX-EU-135')
        ->and($result->totals->taxExclusiveTotal)
        ->toBe('300.00')
        ->and($result->totals->taxTotal)
        ->toBe('0.00')
        ->and($result->totals->taxInclusiveTotal)
        ->toBe('300.00');
});

it('groups tax items with the same exemption reason together', function (): void {
    $items = [
        new Item(
            description: 'Exempt product A',
            quantity: '1',
            unitPrice: '100.00',
            tax: new Tax(
                category: 'E',
                rate: '0.00',
                exemptionReasonCode: 'VATEX-EU-132',
                exemptionReason: 'Exempt under article 132',
            ),
        ),
        new Item(
            description: 'Exempt product B',
            quantity: '1',
            unitPrice: '200.00',
            tax: new Tax(
                category: 'E',
                rate: '0.00',
                exemptionReasonCode: 'VATEX-EU-132',
                exemptionReason: 'Exempt under article 132',
            ),
        ),
    ];

    $result = $this->calculator->calculate($items);

    expect($result->taxSummaries)
        ->toHaveCount(1)
        ->and($result->taxSummaries[0]->category)
        ->toBe('E')
        ->and($result->taxSummaries[0]->exemptionReasonCode)
        ->toBe('VATEX-EU-132')
        ->and($result->taxSummaries[0]->taxableAmount)
        ->toBe('300.00')
        ->and($result->taxSummaries[0]->taxAmount)
        ->toBe('0.00');
});

it('keeps tax groups with different exemption reason texts separate', function (): void {
    $items = [
        new Item(
            description: 'Exempt product A',
            quantity: '1',
            unitPrice: '100.00',
            tax: new Tax(
                category: 'E',
                rate: '0.00',
                exemptionReasonCode: 'VATEX-EU-132',
                exemptionReason: 'Exempt under article 132',
            ),
        ),
        new Item(
            description: 'Exempt product B',
            quantity: '1',
            unitPrice: '200.00',
            tax: new Tax(
                category: 'E',
                rate: '0.00',
                exemptionReasonCode: 'VATEX-EU-132',
                exemptionReason: null,
            ),
        ),
    ];

    $result = $this->calculator->calculate($items);

    expect($result->taxSummaries)
        ->toHaveCount(2)
        ->and($result->taxSummaries[0]->exemptionReason)
        ->toBe('Exempt under article 132')
        ->and($result->taxSummaries[1]->exemptionReason)
        ->toBeNull()
        ->and($result->totals->taxExclusiveTotal)
        ->toBe('300.00')
        ->and($result->totals->taxTotal)
        ->toBe('0.00');
});

it('normalizes tax rates with leading zeros', function (): void {
    $item = new Item(
        description: 'Product',
        quantity: '1',
        unitPrice: '100.00',
        tax: new Tax(category: 'S', rate: '019.0'),
    );

    $result = $this->calculator->calculate([$item]);

    expect($result->taxSummaries[0]->rate)
        ->toBe('19.00');
});

it('throws for tax rates with more than two decimal places', function (): void {
    $item = new Item(
        description: 'Product',
        quantity: '1',
        unitPrice: '100.00',
        tax: new Tax(category: 'S', rate: '19.000'),
    );

    expect(fn() => $this->calculator->calculate([$item]))
        ->toThrow(InvoiceTaxCalculationException::class);
});

it('throws for tax rates with invalid formats', function (string $rate): void {
    $item = new Item(
        description: 'Product',
        quantity: '1',
        unitPrice: '100.00',
        tax: new Tax(category: 'S', rate: $rate),
    );

    expect(fn() => $this->calculator->calculate([$item]))
        ->toThrow(InvoiceTaxCalculationException::class);
})->with([
    'negative rate' => '-19.00',
    'comma separator' => '19,00',
    'letters' => 'abc',
    'empty string' => '',
]);

it('calculates mixed tax categories including not subject to VAT', function (): void {
    $items = [
        new Item(
            description: 'Standard VAT product',
            quantity: '1',
            unitPrice: '100.00',
            tax: new Tax(category: 'S', rate: '19.00'),
        ),
        new Item(
            description: 'Not subject to VAT service',
            quantity: '1',
            unitPrice: '200.00',
            tax: new Tax(category: 'O', rate: null),
        ),
    ];

    $result = $this->calculator->calculate($items);

    expect($result->items)
        ->toHaveCount(2)
        ->and($result->taxSummaries)
        ->toHaveCount(2)
        ->and($result->totals->taxExclusiveTotal)
        ->toBe('300.00')
        ->and($result->totals->taxTotal)
        ->toBe('19.00')
        ->and($result->totals->taxInclusiveTotal)
        ->toBe('319.00');
});
