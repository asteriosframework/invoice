<?php

declare(strict_types=1);

namespace Asterios\Invoice\Tests\Exception;

use Asterios\Invoice\Exception\InvoiceException;
use Asterios\Invoice\Exception\InvoiceTaxCalculationException;
use RuntimeException;

it('extends InvoiceException', function (): void {
    $exception = new InvoiceTaxCalculationException('Tax Calculation error');

    expect($exception)
        ->toBeInstanceOf(InvoiceException::class)
        ->toBeInstanceOf(RuntimeException::class)
        ->and($exception->getMessage())
        ->toBe('Tax Calculation error');
});