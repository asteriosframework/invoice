<?php

declare(strict_types=1);

use Asterios\Invoice\Data\InvoiceData;
use Asterios\Invoice\Factory\InvoiceFactory;
use Asterios\Invoice\Invoice;
use Asterios\Invoice\Model\Party;

it('creates an invoice from data without modifying the values', function (): void {
    $seller = new Party(name: 'Seller GmbH');
    $buyer = new Party(name: 'Buyer GmbH');
    $issueDate = new DateTimeImmutable('2026-01-01');

    $data = new InvoiceData(
        number: 'RE-2026-001',
        issueDate: $issueDate,
        seller: $seller,
        buyer: $buyer,
        items: [],
        buyerReference: '04011000-12345-67',
        profile: 'urn:factur-x.eu:1p0:en16931',
        format: 'factur-x',
        specificationVersion: '1.0',
        additionalData: [
            'source' => 'ERP',
            'customReference' => 'ABC-123',
        ],
    );

    $invoice = (new InvoiceFactory())->createFromData($data);

    expect($invoice)->toBeInstanceOf(Invoice::class)
        ->and($invoice->number)->toBe($data->number)
        ->and($invoice->issueDate)->toBe($data->issueDate)
        ->and($invoice->seller)->toBe($data->seller)
        ->and($invoice->buyer)->toBe($data->buyer)
        ->and($invoice->items)->toBe($data->items)
        ->and($invoice->buyerReference)->toBe($data->buyerReference)
        ->and($invoice->profile)->toBe($data->profile)
        ->and($invoice->format)->toBe($data->format)
        ->and($invoice->specificationVersion)->toBe($data->specificationVersion)
        ->and($invoice->additionalData)->toBe($data->additionalData);
});
