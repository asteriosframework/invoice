<?php

declare(strict_types=1);

use Asterios\Invoice\Model\Party;

it('stores party details', function (): void {
    $party = new Party(
        name: 'Example GmbH',
        vatId: 'DE123456789',
        taxNumber: '123/456/78901',
        email: 'invoice@example.com',
        phone: '+49 30 123456',
    );

    expect($party->name)->toBe('Example GmbH')
        ->and($party->vatId)->toBe('DE123456789')
        ->and($party->taxNumber)->toBe('123/456/78901')
        ->and($party->email)->toBe('invoice@example.com')
        ->and($party->phone)->toBe('+49 30 123456');
});

it('allows optional party details to be omitted', function (): void {
    $party = new Party(name: 'Example GmbH');

    expect($party->name)->toBe('Example GmbH')
        ->and($party->vatId)->toBeNull()
        ->and($party->taxNumber)->toBeNull()
        ->and($party->email)->toBeNull()
        ->and($party->phone)->toBeNull();
});