<?php

declare(strict_types=1);

use Asterios\Invoice\Model\Address;
use Asterios\Invoice\Model\Party;

it('stores party details', function (): void {
    $address = new Address(
        street: 'Musterstraße 1',
        additionalAddressLine: 'Gebäude A',
        postalCode: '10115',
        city: 'Berlin',
        countrySubdivision: 'Berlin',
        countryCode: 'DE',
    );

    $party = new Party(
        name: 'Example GmbH',
        vatId: 'DE123456789',
        taxNumber: '123/456/78901',
        email: 'invoice@example.com',
        phone: '+49 30 123456',
        address: $address,
        electronicAddress: 'invoice@example.com',
        electronicAddressScheme: 'EM',
        partyIdentification: '123456789',
        partyIdentificationScheme: '0088',
    );

    expect($party->name)->toBe('Example GmbH')
        ->and($party->vatId)->toBe('DE123456789')
        ->and($party->taxNumber)->toBe('123/456/78901')
        ->and($party->email)->toBe('invoice@example.com')
        ->and($party->phone)->toBe('+49 30 123456')
        ->and($party->address)->toBe($address)
        ->and($party->electronicAddress)->toBe('invoice@example.com')
        ->and($party->electronicAddressScheme)->toBe('EM')
        ->and($party->partyIdentification)->toBe('123456789')
        ->and($party->partyIdentificationScheme)->toBe('0088');
});

it('allows optional party details to be omitted', function (): void {
    $party = new Party(name: 'Example GmbH');

    expect($party->name)->toBe('Example GmbH')
        ->and($party->vatId)->toBeNull()
        ->and($party->taxNumber)->toBeNull()
        ->and($party->email)->toBeNull()
        ->and($party->phone)->toBeNull()
        ->and($party->address)->toBeNull()
        ->and($party->electronicAddress)->toBeNull()
        ->and($party->electronicAddressScheme)->toBeNull()
        ->and($party->partyIdentification)->toBeNull()
        ->and($party->partyIdentificationScheme)->toBeNull();
});
