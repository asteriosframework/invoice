<?php

declare(strict_types=1);

use Asterios\Invoice\Model\Money;

it('stores monetary values without floating point numbers', function (): void {
    $money = new Money('123.45');

    expect($money->minorUnits())->toBe('12345')
        ->and($money->amount())->toBe('123.45')
        ->and($money->currency)->toBe('EUR');
});

it('normalizes leading zeros', function (): void {
    $money = new Money('00123.45');

    expect($money->amount())->toBe('123.45')
        ->and($money->minorUnits())->toBe('12345');
});

it('normalizes negative zero', function (): void {
    $money = new Money('-0.00');

    expect($money->amount())->toBe('0.00')
        ->and($money->minorUnits())->toBe('0');
});

it('supports addition', function (): void {
    $first = new Money('100.25');
    $second = new Money('50.75');

    expect($first->add($second)->amount())->toBe('151.00');
});

it('supports subtraction', function (): void {
    $first = new Money('100.00');
    $second = new Money('25.50');

    expect($first->subtract($second)->amount())->toBe('74.50');
});

it('supports negative values', function (): void {
    $money = new Money('-12.50');

    expect($money->minorUnits())->toBe('-1250')
        ->and($money->amount())->toBe('-12.50');
});

it('supports addition of negative values', function (): void {
    $first = new Money('5.00');
    $second = new Money('-10.00');

    expect($first->add($second)->amount())->toBe('-5.00');
});

it('supports subtraction of negative values', function (): void {
    $first = new Money('5.00');
    $second = new Money('-10.00');

    expect($first->subtract($second)->amount())->toBe('15.00');
});

it('supports addition of large monetary values', function (): void {
    $first = new Money('999999999999999999999999.99');
    $second = new Money('0.01');

    expect($first->add($second)->amount())
        ->toBe('1000000000000000000000000.00');
});

it('supports subtraction resulting in zero', function (): void {
    $first = new Money('100.00');
    $second = new Money('100.00');

    expect($first->subtract($second)->amount())->toBe('0.00');
});

it('rejects invalid decimal values', function (): void {
    expect(fn () => new Money('12.345'))
        ->toThrow(InvalidArgumentException::class);
});

it('rejects amounts with non numeric characters', function (): void {
    expect(fn () => new Money('12abc'))
        ->toThrow(InvalidArgumentException::class);
});

it('rejects amounts exceeding the maximum supported length', function (): void {
    $amount = str_repeat('9', 1001) . '.00';

    expect(fn () => new Money($amount))
        ->toThrow(InvalidArgumentException::class);
});

it('supports multiplication by an integer factor', function (): void {
    $money = new Money('100.00');

    expect($money->multiply('2')->amount())->toBe('200.00');
});

it('supports multiplication by a decimal factor', function (): void {
    $money = new Money('19.99');

    expect($money->multiply('1.5')->amount())->toBe('29.99');
});

it('rounds multiplication half up', function (): void {
    $money = new Money('0.01');

    expect($money->multiply('1.5')->amount())->toBe('0.02');
});

it('supports negative multiplication', function (): void {
    $money = new Money('-10.00');

    expect($money->multiply('1.5')->amount())->toBe('-15.00');
});

it('supports multiplication by a negative factor', function (): void {
    $money = new Money('10.00');

    expect($money->multiply('-1.5')->amount())->toBe('-15.00');
});

it('supports multiplication by zero', function (): void {
    $money = new Money('123.45');

    expect($money->multiply('0')->amount())->toBe('0.00');
});

it('supports multiplication of large monetary values', function (): void {
    $money = new Money('999999999999999999999999.99');

    expect($money->multiply('2')->amount())
        ->toBe('1999999999999999999999999.98');
});

it('rejects invalid multiplication factors', function (): void {
    $money = new Money('100.00');

    expect(fn () => $money->multiply('1.1234567'))
        ->toThrow(InvalidArgumentException::class);
});

it('rejects multiplication factors exceeding the maximum supported length', function (): void {
    $money = new Money('100.00');
    $factor = str_repeat('9', 1001);

    expect(fn () => $money->multiply($factor))
        ->toThrow(InvalidArgumentException::class);
});

it('rejects addition with different currencies', function (): void {
    $first = new Money('10.00', 'EUR');
    $second = new Money('10.00', 'USD');

    expect(fn () => $first->add($second))
        ->toThrow(InvalidArgumentException::class);
});

it('rejects subtraction with different currencies', function (): void {
    $first = new Money('10.00', 'EUR');
    $second = new Money('10.00', 'USD');

    expect(fn () => $first->subtract($second))
        ->toThrow(InvalidArgumentException::class);
});
