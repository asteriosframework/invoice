<?php

declare(strict_types=1);

use Asterios\Invoice\Invoice;
use Asterios\Invoice\Model\Item;
use Asterios\Invoice\Model\Party;
use Asterios\Invoice\Model\Payment;
use Asterios\Invoice\Model\Tax;
use Asterios\Invoice\Model\Totals;

it('creates an invoice with required details', function (): void {
    $seller = new Party(name: 'Example Seller');
    $buyer = new Party(name: 'Example Buyer');

    $invoice = new Invoice(
        number: 'INV-2026-001',
        issueDate: new DateTimeImmutable('2026-12-18'),
        seller: $seller,
        buyer: $buyer,
    );

    expect($invoice->number)->toBe('INV-2026-001')
        ->and($invoice->issueDate->format('Y-m-d'))->toBe('2026-12-18')
        ->and($invoice->seller)->toBe($seller)
        ->and($invoice->buyer)->toBe($buyer)
        ->and($invoice->items)->toBe([])
        ->and($invoice->dueDate)->toBeNull()
        ->and($invoice->payment)->toBeNull()
        ->and($invoice->totals)->toBeNull();
});

it('supports invoice items and optional payment and totals', function (): void {
    $seller = new Party(name: 'Example Seller');
    $buyer = new Party(name: 'Example Buyer');
    $tax = new Tax(category: 'S', rate: '19.00');

    $item = new Item(
        description: 'Webentwicklung',
        quantity: '2.00',
        unitPrice: '100.00',
        tax: $tax,
    );

    $payment = new Payment(paymentMeansCode: '58');
    $totals = new Totals(
        lineTotal: '200.00',
        taxExclusiveTotal: '200.00',
        taxTotal: '38.00',
        taxInclusiveTotal: '238.00',
        payableTotal: '238.00',
    );

    $invoice = new Invoice(
        number: 'INV-2026-001',
        issueDate: new DateTimeImmutable('2026-12-18'),
        seller: $seller,
        buyer: $buyer,
        items: [$item],
        dueDate: new DateTimeImmutable('2027-01-01'),
        payment: $payment,
        totals: $totals,
    );

    expect($invoice->items)->toHaveCount(1)
        ->and($invoice->items[0])->toBe($item)
        ->and($invoice->dueDate->format('Y-m-d'))->toBe('2027-01-01')
        ->and($invoice->payment)->toBe($payment)
        ->and($invoice->totals)->toBe($totals);
});