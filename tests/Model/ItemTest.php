<?php

declare(strict_types=1);

use Asterios\Invoice\Model\Item;
use Asterios\Invoice\Model\Tax;

it('stores invoice item details', function (): void {
    $tax = new Tax(
        category: 'S',
        rate: '19.00',
    );

    $item = new Item(
        description: 'Webentwicklung',
        quantity: '2.00',
        unitPrice: '100.00',
        tax: $tax,
    );

    expect($item->description)->toBe('Webentwicklung')
        ->and($item->quantity)->toBe('2.00')
        ->and($item->unitPrice)->toBe('100.00')
        ->and($item->tax)->toBe($tax);
});