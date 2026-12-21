<?php

declare(strict_types=1);

use Asterios\Invoice\Exception\InvoiceBuilderException;
use Asterios\Invoice\Exception\InvoiceException;

it('extends InvoiceException', function (): void {
    $exception = new InvoiceBuilderException('Builder error');

    expect($exception)
        ->toBeInstanceOf(InvoiceException::class)
        ->toBeInstanceOf(RuntimeException::class)
        ->and($exception->getMessage())
        ->toBe('Builder error');
});