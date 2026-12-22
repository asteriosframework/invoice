<?php
declare(strict_types=1);

namespace Asterios\Invoice\Tests\Exception;

use Asterios\Invoice\Exception\InvoiceDecimalCalculatorException;
use Asterios\Invoice\Exception\InvoiceException;
use RuntimeException;

it('extends InvoiceException', function (): void {
    $exception = new InvoiceDecimalCalculatorException('Decimal Calculation error');

    expect($exception)
        ->toBeInstanceOf(InvoiceException::class)
        ->toBeInstanceOf(RuntimeException::class)
        ->and($exception->getMessage())
        ->toBe('Decimal Calculation error');
});