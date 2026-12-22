<?php

declare(strict_types=1);

use Asterios\Invoice\Model\Tax;

it('stores tax category and rate', function (): void {
    $tax = new Tax(
        category: 'S',
        rate: '19.00',
    );

    expect($tax->category)
        ->toBe('S')
        ->and($tax->rate)
        ->toBe('19.00');
});

it('supports zero percent tax rates', function (): void {
    $tax = new Tax(
        category: 'Z',
        rate: '0.00',
    );

    expect($tax->category)
        ->toBe('Z')
        ->and($tax->rate)
        ->toBe('0.00');
});

it('stores optional exemption details', function (): void {
    $tax = new Tax(
        category: 'E',
        rate: '0.00',
        exemptionReasonCode: 'VATEX-EU-132',
        exemptionReason: 'Exempt from VAT under applicable legislation',
    );

    expect($tax->category)
        ->toBe('E')
        ->and($tax->rate)
        ->toBe('0.00')
        ->and($tax->exemptionReasonCode)
        ->toBe('VATEX-EU-132')
        ->and($tax->exemptionReason)
        ->toBe(
            'Exempt from VAT under applicable legislation',
        );
});

it('supports a missing tax rate for not subject to VAT category', function (): void {
    $tax = new Tax(
        category: 'O',
        rate: null,
    );

    expect($tax->category)
        ->toBe('O')
        ->and($tax->rate)
        ->toBeNull();
});