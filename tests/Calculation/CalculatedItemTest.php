<?php

declare(strict_types=1);

use Asterios\Invoice\Calculation\CalculatedItem;
use Asterios\Invoice\Model\Item;
use Asterios\Invoice\Model\Tax;

it('stores the original item and calculated net amount', function (): void {
    $item = new Item(
        description: 'Pens',
        quantity: '25',
        unitPrice: '5.69',
        tax: new Tax(
            category: 'S',
            rate: '25.00',
        ),
    );

    $calculatedItem = new CalculatedItem(
        item: $item,
        lineNetAmount: '142.25',
    );

    expect($calculatedItem->item)->toBe($item)
        ->and($calculatedItem->lineNetAmount)->toBe('142.25');
});