<?php

declare(strict_types=1);

use Asterios\Invoice\Exception\InvoiceValidationException;
use Asterios\Invoice\Validation\ValidationError;

it('creates a validation error', function (): void {
    $error = new ValidationError(
        code: 'invoice.seller.name.required',
        message: 'Seller name is required.',
        path: 'seller.name',
    );

    expect($error->code)
        ->toBe('invoice.seller.name.required')
        ->and($error->message)
        ->toBe('Seller name is required.')
        ->and($error->path)
        ->toBe('seller.name')
        ->and($error->severity)
        ->toBe('error');
});

it('creates a validation warning', function (): void {
    $warning = new ValidationError(
        code: 'invoice.buyer.email.missing',
        message: 'Buyer email is missing.',
        path: 'buyer.email',
        severity: 'warning',
    );

    expect($warning->severity)->toBe('warning');
});

it('throws an exception for an invalid severity', function (): void {
    new ValidationError(
        code: 'invoice.test.invalid',
        message: 'Invalid severity.',
        severity: 'critical',
    );
})->throws(InvoiceValidationException::class, 'Invalid validation severity "critical".');