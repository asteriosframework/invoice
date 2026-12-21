<?php

declare(strict_types=1);

use Asterios\Invoice\Builder\InvoiceBuilder;
use Asterios\Invoice\Exception\InvoiceBuilderException;
use Asterios\Invoice\Invoice;
use Asterios\Invoice\Model\Item;
use Asterios\Invoice\Model\Party;
use Asterios\Invoice\Model\Tax;

it('creates an invoice with required fields', function (): void {
    $seller = new Party(name: 'Test Seller');
    $buyer = new Party(name: 'Test Buyer');

    $invoice = InvoiceBuilder::create()
        ->number('RE-2026-001')
        ->issueDate(new DateTimeImmutable('2026-12-21'))
        ->seller($seller)
        ->buyer($buyer)
        ->build();

    expect($invoice)
        ->toBeInstanceOf(Invoice::class)
        ->and($invoice->number)
        ->toBe('RE-2026-001')
        ->and($invoice->seller)
        ->toBe($seller)
        ->and($invoice->buyer)
        ->toBe($buyer)
        ->and($invoice->items)
        ->toBe([]);
});

it('throws an exception when required fields are missing', function (): void {
    InvoiceBuilder::create()->build();
})->throws(InvoiceBuilderException::class);

it('adds invoice items', function (): void {
    $item = new Item(
        description: 'Test Item',
        quantity: '2',
        unitPrice: '10.00',
        tax: new Tax(
            category: 'S',
            rate: '19.00',
        ),
    );

    $invoice = InvoiceBuilder::create()
        ->number('RE-2026-002')
        ->issueDate(new DateTimeImmutable('2026-12-21'))
        ->seller(new Party(name: 'Seller'))
        ->buyer(new Party(name: 'Buyer'))
        ->addItem($item)
        ->build();

    expect($invoice->items)
        ->toHaveCount(1)
        ->and($invoice->items[0])
        ->toBe($item);
});

it('preserves optional invoice data', function (): void {
    $dueDate = new DateTimeImmutable('2027-01-20');

    $invoice = InvoiceBuilder::create()
        ->number('RE-2026-003')
        ->issueDate(new DateTimeImmutable('2026-12-21'))
        ->seller(new Party(name: 'Seller'))
        ->buyer(new Party(name: 'Buyer'))
        ->dueDate($dueDate)
        ->buyerReference('PO-12345')
        ->profile('urn:example:profile')
        ->format('CII')
        ->specificationVersion('1.0')
        ->additionalData(['customField' => 'value'])
        ->build();

    expect($invoice->dueDate)
        ->toBe($dueDate)
        ->and($invoice->buyerReference)
        ->toBe('PO-12345')
        ->and($invoice->profile)
        ->toBe('urn:example:profile')
        ->and($invoice->format)
        ->toBe('CII')
        ->and($invoice->specificationVersion)
        ->toBe('1.0')
        ->and($invoice->additionalData)
        ->toBe(['customField' => 'value']);
});

it('throws an exception when invoice number is missing', function (): void {
    InvoiceBuilder::create()
        ->issueDate(new DateTimeImmutable('2026-12-21'))
        ->seller(new Party(name: 'Seller'))
        ->buyer(new Party(name: 'Buyer'))
        ->build();
})->throws(InvoiceBuilderException::class, 'number');

it('throws an exception when issue date is missing', function (): void {
    InvoiceBuilder::create()
        ->number('RE-2026-001')
        ->seller(new Party(name: 'Seller'))
        ->buyer(new Party(name: 'Buyer'))
        ->build();
})->throws(InvoiceBuilderException::class, 'issueDate');

it('throws an exception when seller is missing', function (): void {
    InvoiceBuilder::create()
        ->number('RE-2026-001')
        ->issueDate(new DateTimeImmutable('2026-12-21'))
        ->buyer(new Party(name: 'Buyer'))
        ->build();
})->throws(InvoiceBuilderException::class, 'seller');

it('throws an exception when buyer is missing', function (): void {
    InvoiceBuilder::create()
        ->number('RE-2026-001')
        ->issueDate(new DateTimeImmutable('2026-12-21'))
        ->seller(new Party(name: 'Seller'))
        ->build();
})->throws(InvoiceBuilderException::class, 'buyer');