<?php

declare(strict_types=1);

use Asterios\Invoice\Invoice;

it('can instantiate an invoice', function () {
    $invoice = new Invoice();

    expect($invoice)->toBeInstanceOf(Invoice::class);
});

