<?php

declare(strict_types=1);

use Asterios\Invoice\Calculation\DecimalCalculator;
use Asterios\Invoice\Exception\InvoiceDecimalCalculatorException;

beforeEach(function (): void {
    $this->calculator = new DecimalCalculator();
});

describe('DecimalCalculator::multiply()', function (): void {
    it('multiplies integer values', function (): void {
        expect($this->calculator->multiply('12', '3'))
            ->toBe('36');
    });

    it('multiplies decimal values precisely', function (): void {
        expect($this->calculator->multiply('5.69', '25'))
            ->toBe('142.25');
    });

    it('multiplies values with different decimal scales', function (): void {
        expect($this->calculator->multiply('1.2345', '2.5'))
            ->toBe('3.08625');
    });

    it('supports large values without float conversion', function (): void {
        expect($this->calculator->multiply('999999999999999999', '999999999999999999'))
            ->toBe('999999999999999998000000000000000001');
    });

    it('supports negative values', function (): void {
        expect($this->calculator->multiply('-12.5', '2'))
            ->toBe('-25');
    });

    it('returns zero for zero operands', function (): void {
        expect($this->calculator->multiply('0', '123.45'))
            ->toBe('0');
    });

    it('rejects invalid decimal values', function (): void {
        $this->calculator->multiply('12.3.4', '2');
    })->throws(InvoiceDecimalCalculatorException::class);
});

describe('DecimalCalculator::round()', function (): void {
    it('rounds half up to two decimal places', function (): void {
        expect($this->calculator->round('12.345', 2))
            ->toBe('12.35');
    });

    it('rounds down when the discarded fraction is below five', function (): void {
        expect($this->calculator->round('12.344', 2))
            ->toBe('12.34');
    });

    it('rounds up when the discarded fraction is above five', function (): void {
        expect($this->calculator->round('12.346', 2))
            ->toBe('12.35');
    });

    it('rounds negative values half up by magnitude', function (): void {
        expect($this->calculator->round('-12.345', 2))
            ->toBe('-12.35');
    });

    it('rounds to zero decimal places', function (): void {
        expect($this->calculator->round('12.5', 0))
            ->toBe('13');
    });

    it('supports rounding values smaller than the target scale', function (): void {
        expect($this->calculator->round('0.004', 2))
            ->toBe('0');
    });

    it('preserves values when no rounding is required', function (): void {
        expect($this->calculator->round('12.34', 2))
            ->toBe('12.34');
    });

    it('rejects negative scales', function (): void {
        $this->calculator->round('12.34', -1);
    })->throws(InvoiceDecimalCalculatorException::class);
});
