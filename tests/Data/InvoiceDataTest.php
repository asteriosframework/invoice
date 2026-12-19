<?php

declare(strict_types=1);

use Asterios\Invoice\Data\InvoiceData;
use Asterios\Invoice\Model\Address;
use Asterios\Invoice\Model\Item;
use Asterios\Invoice\Model\Party;
use Asterios\Invoice\Model\Payment;
use Asterios\Invoice\Model\Totals;

it('stores the invoice data without modifying it', function (): void {
    $seller = new Party(
        name: 'Seller GmbH',
        vatId: 'DE123456789',
        email: 'rechnung@seller.example',
        address: new Address(
        street: 'Musterstraße 1',
        postalCode: '12345',
        city: 'Berlin',
        countryCode: 'DE',
        ),
        electronicAddress: 'seller@example.org',
        electronicAddressScheme: 'EM',
    );

    $buyer = new Party(
        name: 'Buyer GmbH',
        vatId: 'DE987654321',
        email: 'buchhaltung@buyer.example',
        address: new Address(
        street: 'Beispielstraße 2',
        postalCode: '54321',
        city: 'Hamburg',
        countryCode: 'DE',
        ),
        electronicAddress: 'buyer@example.org',
        electronicAddressScheme: 'EM',
    );

    $invoiceDate = new DateTimeImmutable('2026-01-01');
    $items = [];

    $data = new InvoiceData(
        number: 'RE-2026-001',
        issueDate: $invoiceDate,
        seller: $seller,
        buyer: $buyer,
        items: $items,
        buyerReference: '04011000-12345-67',
        profile: 'urn:factur-x.eu:1p0:en16931',
        format: 'factur-x',
        specificationVersion: '1.0',
        additionalData: [
            'customReference' => 'ABC-123',
            'source' => 'ERP',
        ],
    );

    expect($data->number)->toBe('RE-2026-001')
        ->and($data->issueDate)->toBe($invoiceDate)
        ->and($data->seller)->toBe($seller)
        ->and($data->buyer)->toBe($buyer)
        ->and($data->items)->toBe($items)
        ->and($data->buyerReference)->toBe('04011000-12345-67')
        ->and($data->profile)->toBe('urn:factur-x.eu:1p0:en16931')
        ->and($data->format)->toBe('factur-x')
        ->and($data->specificationVersion)->toBe('1.0')
        ->and($data->additionalData)->toBe([
            'customReference' => 'ABC-123',
            'source' => 'ERP',
        ]);
});

it('allows optional invoice data to be omitted', function (): void {
    $seller = new Party(
        name: 'Seller GmbH',
        vatId: 'DE123456789',
        email: 'rechnung@seller.example',
        address: new Address(
        street: 'Musterstraße 1',
        postalCode: '12345',
        city: 'Berlin',
        countryCode: 'DE',
        ),
        electronicAddress: 'seller@example.org',
        electronicAddressScheme: 'EM',
    );

    $buyer = new Party(
        name: 'Buyer GmbH',
        vatId: 'DE987654321',
        email: 'buchhaltung@buyer.example',
        address: new Address(
        street: 'Beispielstraße 2',
        postalCode: '54321',
        city: 'Hamburg',
        countryCode: 'DE',
        ),
        electronicAddress: 'buyer@example.org',
        electronicAddressScheme: 'EM',
    );

    $data = new InvoiceData(
        number: 'RE-2026-002',
        issueDate: new DateTimeImmutable('2026-01-01'),
        seller: $seller,
        buyer: $buyer,
        items: [],
    );

    expect($data->dueDate)->toBeNull()
        ->and($data->payment)->toBeNull()
        ->and($data->totals)->toBeNull()
        ->and($data->buyerReference)->toBeNull()
        ->and($data->profile)->toBeNull()
        ->and($data->format)->toBeNull()
        ->and($data->specificationVersion)->toBeNull()
        ->and($data->additionalData)->toBe([]);
});
