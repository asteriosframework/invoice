<?php

declare(strict_types=1);

use Asterios\Invoice\Model\Address;

it('stores address details', function (): void {
    $address = new Address(
        street: 'Musterstraße 1',
        additionalAddressLine: 'Gebäude A',
        postalCode: '10115',
        city: 'Berlin',
        countrySubdivision: 'Berlin',
        countryCode: 'DE',
    );

    expect($address->street)->toBe('Musterstraße 1')
        ->and($address->additionalAddressLine)->toBe('Gebäude A')
        ->and($address->postalCode)->toBe('10115')
        ->and($address->city)->toBe('Berlin')
        ->and($address->countrySubdivision)->toBe('Berlin')
        ->and($address->countryCode)->toBe('DE');
});

it('allows incomplete addresses', function (): void {
    $address = new Address();

    expect($address->street)->toBeNull()
        ->and($address->additionalAddressLine)->toBeNull()
        ->and($address->postalCode)->toBeNull()
        ->and($address->city)->toBeNull()
        ->and($address->countrySubdivision)->toBeNull()
        ->and($address->countryCode)->toBeNull();
});
