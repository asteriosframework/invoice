<?php

declare(strict_types=1);

use Asterios\Invoice\Exception\InvoiceException;

it('extends RuntimeException', function (): void {
    $exception = new InvoiceException('Invoice error');

    expect($exception)
        ->toBeInstanceOf(RuntimeException::class)
        ->and($exception->getMessage())
        ->toBe('Invoice error');
});