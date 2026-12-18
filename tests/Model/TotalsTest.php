<?php

declare(strict_types=1);

use Asterios\Invoice\Model\Totals;

it('initializes totals with zero values', function (): void {
    $totals = new Totals();

    expect($totals->lineTotal)->toBe('0.00')
        ->and($totals->taxExclusiveTotal)->toBe('0.00')
        ->and($totals->taxTotal)->toBe('0.00')
        ->and($totals->taxInclusiveTotal)->toBe('0.00')
        ->and($totals->payableTotal)->toBe('0.00');
});

it('stores calculated total values', function (): void {
    $totals = new Totals(
        lineTotal: '200.00',
        taxExclusiveTotal: '200.00',
        taxTotal: '38.00',
        taxInclusiveTotal: '238.00',
        payableTotal: '238.00',
    );

    expect($totals->lineTotal)->toBe('200.00')
        ->and($totals->taxExclusiveTotal)->toBe('200.00')
        ->and($totals->taxTotal)->toBe('38.00')
        ->and($totals->taxInclusiveTotal)->toBe('238.00')
        ->and($totals->payableTotal)->toBe('238.00');
});