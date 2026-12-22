<?php

declare(strict_types=1);

use Asterios\Invoice\Validation\ValidationError;
use Asterios\Invoice\Validation\ValidationResult;

it('is valid when no errors exist', function (): void {
    $result = new ValidationResult([]);

    expect($result->isValid())
        ->toBeTrue()
        ->and($result->hasErrors())
        ->toBeFalse()
        ->and($result->hasWarnings())
        ->toBeFalse()
        ->and($result->errors())
        ->toBe([])
        ->and($result->warnings())
        ->toBe([])
        ->and($result->all())
        ->toBe([]);
});

it('is invalid when errors exist', function (): void {
    $error = new ValidationError(
        code: 'invoice.seller.name.required',
        message: 'Seller name is required.',
        path: 'seller.name',
    );

    $result = new ValidationResult([$error]);

    expect($result->isValid())
        ->toBeFalse()
        ->and($result->hasErrors())
        ->toBeTrue()
        ->and($result->hasWarnings())
        ->toBeFalse()
        ->and($result->errors())
        ->toBe([$error])
        ->and($result->warnings())
        ->toBe([])
        ->and($result->all())
        ->toBe([$error]);
});

it('remains valid when only warnings exist', function (): void {
    $warning = new ValidationError(
        code: 'invoice.buyer.email.missing',
        message: 'Buyer email is missing.',
        path: 'buyer.email',
        severity: 'warning',
    );

    $result = new ValidationResult([$warning]);

    expect($result->isValid())
        ->toBeTrue()
        ->and($result->hasErrors())
        ->toBeFalse()
        ->and($result->hasWarnings())
        ->toBeTrue()
        ->and($result->errors())
        ->toBe([])
        ->and($result->warnings())
        ->toBe([$warning])
        ->and($result->all())
        ->toBe([$warning]);
});

it('supports mixed errors and warnings', function (): void {
    $error = new ValidationError(
        code: 'invoice.seller.name.required',
        message: 'Seller name is required.',
        path: 'seller.name',
    );

    $warning = new ValidationError(
        code: 'invoice.buyer.email.missing',
        message: 'Buyer email is missing.',
        path: 'buyer.email',
        severity: 'warning',
    );

    $result = new ValidationResult([$error, $warning]);

    expect($result->isValid())
        ->toBeFalse()
        ->and($result->errors())
        ->toBe([$error])
        ->and($result->warnings())
        ->toBe([$warning])
        ->and($result->all())
        ->toBe([$error, $warning]);
});