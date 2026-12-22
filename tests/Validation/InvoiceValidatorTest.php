<?php

declare(strict_types=1);

use Asterios\Invoice\Invoice;
use Asterios\Invoice\Model\Item;
use Asterios\Invoice\Model\Party;
use Asterios\Invoice\Model\Tax;
use Asterios\Invoice\Validation\InvoiceValidator;

it('returns a valid result for a basic valid invoice', function (): void {
    $invoice = new Invoice(
        number: 'INV-2026-001',
        issueDate: new DateTimeImmutable('2026-12-22'),
        seller: new Party(name: 'Seller GmbH'),
        buyer: new Party(name: 'Buyer GmbH'),
        items: [
            new Item(
                description: 'Consulting services',
                quantity: '1',
                unitPrice: '100.00',
                tax: new Tax(category: 'S', rate: '19.00'),
            ),
        ],
    );

    $validator = new InvoiceValidator();
    $result = $validator->validate($invoice);

    expect($result->isValid())
        ->toBeTrue()
        ->and($result->errors())
        ->toBe([]);
});

it('reports an empty invoice number', function (): void {
    $invoice = new Invoice(
        number: '',
        issueDate: new DateTimeImmutable('2026-12-22'),
        seller: new Party(name: 'Seller GmbH'),
        buyer: new Party(name: 'Buyer GmbH'),
        items: [
            new Item(
                description: 'Consulting services',
                quantity: '1',
                unitPrice: '100.00',
                tax: new Tax(category: 'S', rate: '19.00'),
            ),
        ],
    );

    $result = (new InvoiceValidator())->validate($invoice);

    expect($result->isValid())
        ->toBeFalse()
        ->and($result->errors())
        ->toHaveCount(1)
        ->and($result->errors()[0]->code)
        ->toBe('invoice.number.required')
        ->and($result->errors()[0]->path)
        ->toBe('number');
});

it('reports an invoice without items', function (): void {
    $invoice = new Invoice(
        number: 'INV-2026-001',
        issueDate: new DateTimeImmutable('2026-12-22'),
        seller: new Party(name: 'Seller GmbH'),
        buyer: new Party(name: 'Buyer GmbH'),
    );

    $result = (new InvoiceValidator())->validate($invoice);

    expect($result->isValid())
        ->toBeFalse()
        ->and($result->errors())
        ->toHaveCount(1)
        ->and($result->errors()[0]->code)
        ->toBe('invoice.items.required')
        ->and($result->errors()[0]->path)
        ->toBe('items');
});

it('reports an empty seller name', function (): void {
    $invoice = new Invoice(
        number: 'INV-2026-001',
        issueDate: new DateTimeImmutable('2026-12-22'),
        seller: new Party(name: ''),
        buyer: new Party(name: 'Buyer GmbH'),
        items: [
            new Item(
                description: 'Consulting services',
                quantity: '1',
                unitPrice: '100.00',
                tax: new Tax(category: 'S', rate: '19.00'),
            ),
        ],
    );

    $result = (new InvoiceValidator())->validate($invoice);

    expect($result->isValid())
        ->toBeFalse()
        ->and($result->errors()[0]->code)
        ->toBe('invoice.seller.name.required')
        ->and($result->errors()[0]->path)
        ->toBe('seller.name');
});

it('reports an empty buyer name', function (): void {
    $invoice = new Invoice(
        number: 'INV-2026-001',
        issueDate: new DateTimeImmutable('2026-12-22'),
        seller: new Party(name: 'Seller GmbH'),
        buyer: new Party(name: ''),
        items: [
            new Item(
                description: 'Consulting services',
                quantity: '1',
                unitPrice: '100.00',
                tax: new Tax(category: 'S', rate: '19.00'),
            ),
        ],
    );

    $result = (new InvoiceValidator())->validate($invoice);

    expect($result->isValid())
        ->toBeFalse()
        ->and($result->errors()[0]->code)
        ->toBe('invoice.buyer.name.required')
        ->and($result->errors()[0]->path)
        ->toBe('buyer.name');
});

it('reports an empty item description', function (): void {
    $invoice = new Invoice(
        number: 'INV-2026-001',
        issueDate: new DateTimeImmutable('2026-12-22'),
        seller: new Party(name: 'Seller GmbH'),
        buyer: new Party(name: 'Buyer GmbH'),
        items: [
            new Item(
                description: '',
                quantity: '1',
                unitPrice: '100.00',
                tax: new Tax(category: 'S', rate: '19.00'),
            ),
        ],
    );

    $result = (new InvoiceValidator())->validate($invoice);

    expect($result->isValid())
        ->toBeFalse()
        ->and($result->errors()[0]->code)
        ->toBe('invoice.item.description.required')
        ->and($result->errors()[0]->path)
        ->toBe('items.0.description');
});

it('reports a zero item quantity', function (): void {
    $invoice = new Invoice(
        number: 'INV-2026-001',
        issueDate: new DateTimeImmutable('2026-12-22'),
        seller: new Party(name: 'Seller GmbH'),
        buyer: new Party(name: 'Buyer GmbH'),
        items: [
            new Item(
                description: 'Consulting services',
                quantity: '0',
                unitPrice: '100.00',
                tax: new Tax(category: 'S', rate: '19.00'),
            ),
        ],
    );

    $result = (new InvoiceValidator())->validate($invoice);

    expect($result->isValid())
        ->toBeFalse()
        ->and($result->errors()[0]->code)
        ->toBe('invoice.item.quantity.positive')
        ->and($result->errors()[0]->path)
        ->toBe('items.0.quantity');
});

it('reports a negative item quantity', function (): void {
    $invoice = new Invoice(
        number: 'INV-2026-001',
        issueDate: new DateTimeImmutable('2026-12-22'),
        seller: new Party(name: 'Seller GmbH'),
        buyer: new Party(name: 'Buyer GmbH'),
        items: [
            new Item(
                description: 'Consulting services',
                quantity: '-1',
                unitPrice: '100.00',
                tax: new Tax(category: 'S', rate: '19.00'),
            ),
        ],
    );

    $result = (new InvoiceValidator())->validate($invoice);

    expect($result->isValid())
        ->toBeFalse()
        ->and($result->errors()[0]->code)
        ->toBe('invoice.item.quantity.positive');
});

it('reports a negative item unit price', function (): void {
    $invoice = new Invoice(
        number: 'INV-2026-001',
        issueDate: new DateTimeImmutable('2026-12-22'),
        seller: new Party(name: 'Seller GmbH'),
        buyer: new Party(name: 'Buyer GmbH'),
        items: [
            new Item(
                description: 'Consulting services',
                quantity: '1',
                unitPrice: '-100.00',
                tax: new Tax(category: 'S', rate: '19.00'),
            ),
        ],
    );

    $result = (new InvoiceValidator())->validate($invoice);

    expect($result->isValid())
        ->toBeFalse()
        ->and($result->errors()[0]->code)
        ->toBe('invoice.item.unit_price.non_negative')
        ->and($result->errors()[0]->path)
        ->toBe('items.0.unitPrice');
});

it('accepts a small positive item quantity', function (): void {
    $invoice = new Invoice(
        number: 'INV-2026-001',
        issueDate: new DateTimeImmutable('2026-12-22'),
        seller: new Party(name: 'Seller GmbH'),
        buyer: new Party(name: 'Buyer GmbH'),
        items: [
            new Item(
                description: 'Consulting services',
                quantity: '0.0000001',
                unitPrice: '100.00',
                tax: new Tax(category: 'S', rate: '19.00'),
            ),
        ],
    );

    $result = (new InvoiceValidator())->validate($invoice);

    expect($result->isValid())->toBeTrue();
});

it('reports a negative item quantity without float conversion', function (): void {
    $invoice = new Invoice(
        number: 'INV-2026-001',
        issueDate: new DateTimeImmutable('2026-12-22'),
        seller: new Party(name: 'Seller GmbH'),
        buyer: new Party(name: 'Buyer GmbH'),
        items: [
            new Item(
                description: 'Consulting services',
                quantity: '-0.0000001',
                unitPrice: '100.00',
                tax: new Tax(category: 'S', rate: '19.00'),
            ),
        ],
    );

    $result = (new InvoiceValidator())->validate($invoice);

    expect($result->isValid())
        ->toBeFalse()
        ->and($result->errors()[0]->code)
        ->toBe('invoice.item.quantity.positive');
});

it('reports invalid item quantity formats', function (string $quantity): void {
    $invoice = new Invoice(
        number: 'INV-2026-001',
        issueDate: new DateTimeImmutable('2026-12-22'),
        seller: new Party(name: 'Seller GmbH'),
        buyer: new Party(name: 'Buyer GmbH'),
        items: [
            new Item(
                description: 'Consulting services',
                quantity: $quantity,
                unitPrice: '100.00',
                tax: new Tax(category: 'S', rate: '19.00'),
            ),
        ],
    );

    $result = (new InvoiceValidator())->validate($invoice);

    expect($result->isValid())
        ->toBeFalse()
        ->and($result->errors()[0]->code)
        ->toBe('invoice.item.quantity.positive')
        ->and($result->errors()[0]->path)
        ->toBe('items.0.quantity');
})->with([
    'alphabetic value' => 'abc',
    'scientific notation' => '1e3',
    'empty string' => '',
    'multiple decimal separators' => '1.2.3',
    'whitespace' => ' 1 ',
]);

it('reports invalid item unit price formats', function (string $unitPrice): void {
    $invoice = new Invoice(
        number: 'INV-2026-001',
        issueDate: new DateTimeImmutable('2026-12-22'),
        seller: new Party(name: 'Seller GmbH'),
        buyer: new Party(name: 'Buyer GmbH'),
        items: [
            new Item(
                description: 'Consulting services',
                quantity: '1',
                unitPrice: $unitPrice,
                tax: new Tax(category: 'S', rate: '19.00'),
            ),
        ],
    );

    $result = (new InvoiceValidator())->validate($invoice);

    expect($result->isValid())
        ->toBeFalse()
        ->and($result->errors()[0]->code)
        ->toBe('invoice.item.unit_price.non_negative')
        ->and($result->errors()[0]->path)
        ->toBe('items.0.unitPrice');
})->with([
    'alphabetic value' => 'abc',
    'scientific notation' => '1e3',
    'empty string' => '',
    'multiple decimal separators' => '1.2.3',
    'whitespace' => ' 1 ',
]);

it('accepts standard tax category with a positive rate', function (): void {
    $invoice = new Invoice(
        number: 'INV-2026-001',
        issueDate: new DateTimeImmutable('2026-12-22'),
        seller: new Party(name: 'Seller GmbH'),
        buyer: new Party(name: 'Buyer GmbH'),
        items: [
            new Item(
                description: 'Consulting services',
                quantity: '1',
                unitPrice: '100.00',
                tax: new Tax(category: 'S', rate: '19.00'),
            ),
        ],
    );

    $result = (new InvoiceValidator())->validate($invoice);

    expect($result->isValid())->toBeTrue();
});

it('reports a zero standard tax rate', function (): void {
    $invoice = new Invoice(
        number: 'INV-2026-001',
        issueDate: new DateTimeImmutable('2026-12-22'),
        seller: new Party(name: 'Seller GmbH'),
        buyer: new Party(name: 'Buyer GmbH'),
        items: [
            new Item(
                description: 'Consulting services',
                quantity: '1',
                unitPrice: '100.00',
                tax: new Tax(category: 'S', rate: '0.00'),
            ),
        ],
    );

    $result = (new InvoiceValidator())->validate($invoice);

    expect($result->isValid())
        ->toBeFalse()
        ->and($result->errors()[0]->code)
        ->toBe('invoice.tax.rate.positive');
});

it('reports a missing standard tax rate', function (): void {
    $invoice = new Invoice(
        number: 'INV-2026-001',
        issueDate: new DateTimeImmutable('2026-12-22'),
        seller: new Party(name: 'Seller GmbH'),
        buyer: new Party(name: 'Buyer GmbH'),
        items: [
            new Item(
                description: 'Consulting services',
                quantity: '1',
                unitPrice: '100.00',
                tax: new Tax(category: 'S', rate: null),
            ),
        ],
    );

    $result = (new InvoiceValidator())->validate($invoice);

    expect($result->isValid())
        ->toBeFalse()
        ->and($result->errors()[0]->code)
        ->toBe('invoice.tax.rate.invalid');
});

it('accepts zero rated tax categories', function (string $category): void {
    $invoice = new Invoice(
        number: 'INV-2026-001',
        issueDate: new DateTimeImmutable('2026-12-22'),
        seller: new Party(name: 'Seller GmbH'),
        buyer: new Party(name: 'Buyer GmbH'),
        items: [
            new Item(
                description: 'Tax exempt service',
                quantity: '1',
                unitPrice: '100.00',
                tax: new Tax(category: $category, rate: '0.00'),
            ),
        ],
    );

    $result = (new InvoiceValidator())->validate($invoice);

    expect($result->isValid())->toBeTrue();
})->with(['Z', 'E', 'AE', 'G', 'K']);

it('reports a non zero rate for zero rated tax categories', function (string $category): void {
    $invoice = new Invoice(
        number: 'INV-2026-001',
        issueDate: new DateTimeImmutable('2026-12-22'),
        seller: new Party(name: 'Seller GmbH'),
        buyer: new Party(name: 'Buyer GmbH'),
        items: [
            new Item(
                description: 'Tax exempt service',
                quantity: '1',
                unitPrice: '100.00',
                tax: new Tax(category: $category, rate: '19.00'),
            ),
        ],
    );

    $result = (new InvoiceValidator())->validate($invoice);

    expect($result->isValid())
        ->toBeFalse()
        ->and($result->errors()[0]->code)
        ->toBe('invoice.tax.rate.zero');
})->with(['Z', 'E', 'AE', 'G', 'K']);

it('accepts tax category O without a rate', function (): void {
    $invoice = new Invoice(
        number: 'INV-2026-001',
        issueDate: new DateTimeImmutable('2026-12-22'),
        seller: new Party(name: 'Seller GmbH'),
        buyer: new Party(name: 'Buyer GmbH'),
        items: [
            new Item(
                description: 'Outside scope service',
                quantity: '1',
                unitPrice: '100.00',
                tax: new Tax(category: 'O', rate: null),
            ),
        ],
    );

    $result = (new InvoiceValidator())->validate($invoice);

    expect($result->isValid())->toBeTrue();
});

it('reports a rate for tax category O', function (): void {
    $invoice = new Invoice(
        number: 'INV-2026-001',
        issueDate: new DateTimeImmutable('2026-12-22'),
        seller: new Party(name: 'Seller GmbH'),
        buyer: new Party(name: 'Buyer GmbH'),
        items: [
            new Item(
                description: 'Outside scope service',
                quantity: '1',
                unitPrice: '100.00',
                tax: new Tax(category: 'O', rate: '0.00'),
            ),
        ],
    );

    $result = (new InvoiceValidator())->validate($invoice);

    expect($result->isValid())
        ->toBeFalse()
        ->and($result->errors()[0]->code)
        ->toBe('invoice.tax.rate.not_allowed');
});

it('reports an unsupported tax category', function (): void {
    $invoice = new Invoice(
        number: 'INV-2026-001',
        issueDate: new DateTimeImmutable('2026-12-22'),
        seller: new Party(name: 'Seller GmbH'),
        buyer: new Party(name: 'Buyer GmbH'),
        items: [
            new Item(
                description: 'Service',
                quantity: '1',
                unitPrice: '100.00',
                tax: new Tax(category: 'X', rate: '19.00'),
            ),
        ],
    );

    $result = (new InvoiceValidator())->validate($invoice);

    expect($result->isValid())
        ->toBeFalse()
        ->and($result->errors()[0]->code)
        ->toBe('invoice.tax.category.unsupported');
});

it('reports negative standard tax rates', function (string $rate): void {
    $invoice = new Invoice(
        number: 'INV-2026-001',
        issueDate: new DateTimeImmutable('2026-12-22'),
        seller: new Party(name: 'Seller GmbH'),
        buyer: new Party(name: 'Buyer GmbH'),
        items: [
            new Item(
                description: 'Consulting services',
                quantity: '1',
                unitPrice: '100.00',
                tax: new Tax(category: 'S', rate: $rate),
            ),
        ],
    );

    $result = (new InvoiceValidator())->validate($invoice);

    expect($result->isValid())
        ->toBeFalse()
        ->and($result->errors()[0]->code)
        ->toBe('invoice.tax.rate.positive');
})->with([
    'negative integer rate' => '-19',
    'negative decimal rate' => '-19.00',
    'negative small rate' => '-0.01',
]);

it('reports invalid standard tax rate formats', function (string $rate): void {
    $invoice = new Invoice(
        number: 'INV-2026-001',
        issueDate: new DateTimeImmutable('2026-12-22'),
        seller: new Party(name: 'Seller GmbH'),
        buyer: new Party(name: 'Buyer GmbH'),
        items: [
            new Item(
                description: 'Consulting services',
                quantity: '1',
                unitPrice: '100.00',
                tax: new Tax(category: 'S', rate: $rate),
            ),
        ],
    );

    $result = (new InvoiceValidator())->validate($invoice);

    expect($result->isValid())
        ->toBeFalse()
        ->and($result->errors()[0]->code)
        ->toBe('invoice.tax.rate.invalid');
})->with([
    'alphabetic value' => 'abc',
    'scientific notation' => '1e2',
    'multiple decimal separators' => '1.2.3',
    'empty string' => '',
    'whitespace' => ' 19.00 ',
]);

it('accepts a small positive standard tax rate', function (string $rate): void {
    $invoice = new Invoice(
        number: 'INV-2026-001',
        issueDate: new DateTimeImmutable('2026-12-22'),
        seller: new Party(name: 'Seller GmbH'),
        buyer: new Party(name: 'Buyer GmbH'),
        items: [
            new Item(
                description: 'Consulting services',
                quantity: '1',
                unitPrice: '100.00',
                tax: new Tax(category: 'S', rate: $rate),
            ),
        ],
    );

    $result = (new InvoiceValidator())->validate($invoice);

    expect($result->isValid())->toBeTrue();
})->with([
    'one percent' => '1.00',
    'small positive rate' => '0.01',
]);

it('reports zero standard tax rates in different formats', function (string $rate): void {
    $invoice = new Invoice(
        number: 'INV-2026-001',
        issueDate: new DateTimeImmutable('2026-12-22'),
        seller: new Party(name: 'Seller GmbH'),
        buyer: new Party(name: 'Buyer GmbH'),
        items: [
            new Item(
                description: 'Consulting services',
                quantity: '1',
                unitPrice: '100.00',
                tax: new Tax(category: 'S', rate: $rate),
            ),
        ],
    );

    $result = (new InvoiceValidator())->validate($invoice);

    expect($result->isValid())
        ->toBeFalse()
        ->and($result->errors()[0]->code)
        ->toBe('invoice.tax.rate.positive');
})->with([
    'integer zero' => '0',
    'one decimal zero' => '0.0',
    'two decimal zero' => '0.00',
]);

it('rejects negative tax rates for zero tax categories', function (
    string $category,
    string $rate,
): void {
    $invoice = new Invoice(
        number: 'INV-2026-001',
        issueDate: new DateTimeImmutable('2026-12-22'),
        seller: new Party(name: 'Seller GmbH'),
        buyer: new Party(name: 'Buyer GmbH'),
        items: [
            new Item(
                description: 'Consulting services',
                quantity: '1',
                unitPrice: '100.00',
                tax: new Tax(category: $category, rate: $rate),
            ),
        ],
    );

    $result = (new InvoiceValidator())->validate($invoice);

    expect($result->isValid())
        ->toBeFalse()
        ->and($result->errors()[0]->code)
        ->toBe('invoice.tax.rate.zero');
})->with([
    'Z negative integer' => ['Z', '-19'],
    'Z negative decimal' => ['Z', '-0.01'],
    'E negative integer' => ['E', '-19'],
    'E negative decimal' => ['E', '-0.01'],
    'AE negative integer' => ['AE', '-19'],
    'AE negative decimal' => ['AE', '-0.01'],
    'G negative integer' => ['G', '-19'],
    'G negative decimal' => ['G', '-0.01'],
    'K negative integer' => ['K', '-19'],
    'K negative decimal' => ['K', '-0.01'],
]);

it('accepts zero tax rates in different formats for zero tax categories', function (
    string $category,
    string $rate,
): void {
    $invoice = new Invoice(
        number: 'INV-2026-001',
        issueDate: new DateTimeImmutable('2026-12-22'),
        seller: new Party(name: 'Seller GmbH'),
        buyer: new Party(name: 'Buyer GmbH'),
        items: [
            new Item(
                description: 'Consulting services',
                quantity: '1',
                unitPrice: '100.00',
                tax: new Tax(category: $category, rate: $rate),
            ),
        ],
    );

    $result = (new InvoiceValidator())->validate($invoice);

    expect($result->isValid())->toBeTrue();
})->with([
    'Z integer zero' => ['Z', '0'],
    'Z decimal zero' => ['Z', '0.0'],
    'Z formatted zero' => ['Z', '0.00'],
    'E integer zero' => ['E', '0'],
    'E decimal zero' => ['E', '0.0'],
    'E formatted zero' => ['E', '0.00'],
    'AE integer zero' => ['AE', '0'],
    'AE decimal zero' => ['AE', '0.0'],
    'AE formatted zero' => ['AE', '0.00'],
    'G integer zero' => ['G', '0'],
    'G decimal zero' => ['G', '0.0'],
    'G formatted zero' => ['G', '0.00'],
    'K integer zero' => ['K', '0'],
    'K decimal zero' => ['K', '0.0'],
    'K formatted zero' => ['K', '0.00'],
]);