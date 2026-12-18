<?php

declare(strict_types=1);

use Asterios\Invoice\Model\Payment;

it('stores payment details', function (): void {
    $payment = new Payment(
        paymentMeansCode: '58',
        iban: 'DE89370400440532013000',
        bic: 'COBADEFFXXX',
        paymentReference: 'INV-2026-001',
        paymentTerms: 'Zahlbar innerhalb von 14 Tagen',
    );

    expect($payment->paymentMeansCode)->toBe('58')
        ->and($payment->iban)->toBe('DE89370400440532013000')
        ->and($payment->bic)->toBe('COBADEFFXXX')
        ->and($payment->paymentReference)->toBe('INV-2026-001')
        ->and($payment->paymentTerms)->toBe('Zahlbar innerhalb von 14 Tagen');
});

it('allows payment details to be omitted', function (): void {
    $payment = new Payment();

    expect($payment->paymentMeansCode)->toBeNull()
        ->and($payment->iban)->toBeNull()
        ->and($payment->bic)->toBeNull()
        ->and($payment->paymentReference)->toBeNull()
        ->and($payment->paymentTerms)->toBeNull();
});