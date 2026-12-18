<?php

declare(strict_types=1);

use Asterios\Invoice\Model\Tax;

it('stores tax category and rate', function (): void {
    $tax = new Tax(
        category: 'S',
        rate: '19.00',
    );

    expect($tax->category)->toBe('S')
        ->and($tax->rate)->toBe('19.00');
});

it('supports zero percent tax rates', function (): void {
    $tax = new Tax(
        category: 'Z',
        rate: '0.00',
    );

    expect($tax->category)->toBe('Z')
        ->and($tax->rate)->toBe('0.00');
});