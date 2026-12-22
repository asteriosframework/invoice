<?php

declare(strict_types=1);

use Asterios\Invoice\Calculation\TaxSummary;

it('stores the aggregated tax calculation values', function (): void {
    $taxSummary = new TaxSummary(
        category: 'S',
        rate: '25.00',
        taxableAmount: '354.46',
        taxAmount: '88.62',
    );

    expect($taxSummary->category)->toBe('S')
        ->and($taxSummary->rate)->toBe('25.00')
        ->and($taxSummary->taxableAmount)->toBe('354.46')
        ->and($taxSummary->taxAmount)->toBe('88.62');
});