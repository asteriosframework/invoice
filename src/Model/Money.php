<?php

declare(strict_types=1);

namespace Asterios\Invoice\Model;

use InvalidArgumentException;

readonly class Money
{
    private const int MAX_AMOUNT_DIGITS = 1000;
    private const int MAX_FACTOR_DIGITS = 1000;

    private string $minorUnits;

    public function __construct(
        string $amount,
        public string $currency = 'EUR',
    ) {
        $this->minorUnits = self::parseAmount($amount);
    }

    public function amount(): string
    {
        return self::minorUnitsToAmount($this->minorUnits);
    }

    public function minorUnits(): string
    {
        return $this->minorUnits;
    }

    public function add(self $money): self
    {
        $this->assertSameCurrency($money);

        $result = self::addSigned(
            $this->minorUnits,
            $money->minorUnits,
        );

        return new self(
            self::minorUnitsToAmount($result),
            $this->currency,
        );
    }

    public function subtract(self $money): self
    {
        $this->assertSameCurrency($money);

        $result = self::addSigned(
            $this->minorUnits,
            self::negate($money->minorUnits),
        );

        return new self(
            self::minorUnitsToAmount($result),
            $this->currency,
        );
    }

    public function multiply(string $factor): self
    {
        if (! preg_match('/^-?\d+(?:\.\d{1,6})?$/', $factor)) {
            throw new InvalidArgumentException(
                'Factor must be a decimal value with up to six fractional digits.',
            );
        }

        $negativeFactor = str_starts_with($factor, '-');
        $factor = ltrim($factor, '-');

        [$whole, $fraction] = array_pad(
            explode('.', $factor, 2),
            2,
            '',
        );

        if (strlen($whole) > self::MAX_FACTOR_DIGITS) {
            throw new InvalidArgumentException(
                'Factor exceeds the maximum supported length.',
            );
        }

        $factorDigits = self::normalizeUnsigned(
            $whole . str_pad($fraction, 6, '0'),
        );

        $product = self::multiplyUnsigned(
            self::absolute($this->minorUnits),
            $factorDigits,
        );

        // The factor has six decimal places.
        // Round half up to the nearest minor unit.
        $product = str_pad($product, 7, '0', STR_PAD_LEFT);

        $result = substr($product, 0, -6);
        $remainder = substr($product, -6);

        if ((int) $remainder >= 500000) {
            $result = self::addUnsigned($result, '1');
        }

        $negative = self::isNegative($this->minorUnits) !== $negativeFactor;

        if ($negative) {
            $result = '-' . $result;
        }

        $result = self::normalizeSigned($result);

        return new self(
            self::minorUnitsToAmount($result),
            $this->currency,
        );
    }

    private static function parseAmount(string $amount): string
    {
        if (! preg_match('/^-?\d+(?:\.\d{1,2})?$/', $amount)) {
            throw new InvalidArgumentException(
                'Amount must be a decimal value with up to two fractional digits.',
            );
        }

        $negative = str_starts_with($amount, '-');
        $amount = ltrim($amount, '-');

        [$whole, $fraction] = array_pad(
            explode('.', $amount, 2),
            2,
            '',
        );

        if (strlen($whole) > self::MAX_AMOUNT_DIGITS) {
            throw new InvalidArgumentException(
                'Amount exceeds the maximum supported length.',
            );
        }

        $digits = self::normalizeUnsigned(
            $whole . str_pad($fraction, 2, '0'),
        );

        if ($negative) {
            return self::normalizeSigned('-' . $digits);
        }

        return self::normalizeSigned($digits);
    }

    private static function minorUnitsToAmount(string $minorUnits): string
    {
        $negative = self::isNegative($minorUnits);
        $digits = self::absolute($minorUnits);

        $digits = str_pad($digits, 3, '0', STR_PAD_LEFT);

        $whole = substr($digits, 0, -2);
        $fraction = substr($digits, -2);

        if ($negative) {
            return '-' . $whole . '.' . $fraction;
        }

        return $whole . '.' . $fraction;
    }

    private static function addSigned(string $a, string $b): string
    {
        $negativeA = self::isNegative($a);
        $negativeB = self::isNegative($b);

        $a = self::absolute($a);
        $b = self::absolute($b);

        if ($negativeA === $negativeB) {
            $result = self::addUnsigned($a, $b);

            if ($negativeA) {
                return self::normalizeSigned('-' . $result);
            }

            return self::normalizeSigned($result);
        }

        $comparison = self::compareUnsigned($a, $b);

        if ($comparison === 0) {
            return '0';
        }

        if ($comparison > 0) {
            $result = self::subtractUnsigned($a, $b);

            if ($negativeA) {
                return '-' . $result;
            }

            return $result;
        }

        $result = self::subtractUnsigned($b, $a);

        if ($negativeB) {
            return '-' . $result;
        }

        return $result;
    }

    private static function addUnsigned(string $a, string $b): string
    {
        $a = strrev($a);
        $b = strrev($b);

        $length = max(strlen($a), strlen($b));
        $carry = 0;
        $result = '';

        for ($i = 0; $i < $length; $i++) {
            $sum = (int) ($a[$i] ?? '0')
                + (int) ($b[$i] ?? '0')
                + $carry;

            $result .= $sum % 10;
            $carry = intdiv($sum, 10);
        }

        if ($carry > 0) {
            $result .= $carry;
        }

        return self::normalizeUnsigned(strrev($result));
    }

    private static function subtractUnsigned(string $a, string $b): string
    {
        $a = strrev($a);
        $b = strrev($b);

        $length = strlen($a);
        $borrow = 0;
        $result = '';

        for ($i = 0; $i < $length; $i++) {
            $digit = (int) $a[$i]
                - (int) ($b[$i] ?? '0')
                - $borrow;

            if ($digit < 0) {
                $digit += 10;
                $borrow = 1;
            } else {
                $borrow = 0;
            }

            $result .= $digit;
        }

        return self::normalizeUnsigned(strrev($result));
    }

    private static function multiplyUnsigned(string $a, string $b): string
    {
        $aLength = strlen($a);
        $bLength = strlen($b);

        $result = array_fill(0, $aLength + $bLength, 0);

        for ($i = $aLength - 1; $i >= 0; $i--) {
            for ($j = $bLength - 1; $j >= 0; $j--) {
                $position = $i + $j + 1;

                $value = (int) $a[$i] * (int) $b[$j]
                    + $result[$position];

                $result[$position] = $value % 10;
                $result[$position - 1] += intdiv($value, 10);
            }
        }

        return self::normalizeUnsigned(implode('', $result));
    }

    private static function compareUnsigned(string $a, string $b): int
    {
        $a = self::normalizeUnsigned($a);
        $b = self::normalizeUnsigned($b);

        $aLength = strlen($a);
        $bLength = strlen($b);

        if ($aLength !== $bLength) {
            return $aLength <=> $bLength;
        }

        return strcmp($a, $b) <=> 0;
    }

    private static function normalizeUnsigned(string $value): string
    {
        $value = ltrim($value, '0');

        if ($value === '') {
            return '0';
        }

        return $value;
    }

    private static function normalizeSigned(string $value): string
    {
        if (str_starts_with($value, '-')) {
            $digits = self::normalizeUnsigned(substr($value, 1));

            if ($digits === '0') {
                return '0';
            }

            return '-' . $digits;
        }

        return self::normalizeUnsigned($value);
    }

    private static function absolute(string $value): string
    {
        if (str_starts_with($value, '-')) {
            return substr($value, 1);
        }

        return $value;
    }

    private static function isNegative(string $value): bool
    {
        return str_starts_with($value, '-');
    }

    private static function negate(string $value): string
    {
        if (self::isNegative($value)) {
            return substr($value, 1);
        }

        if ($value === '0') {
            return '0';
        }

        return '-' . $value;
    }

    private function assertSameCurrency(self $money): void
    {
        if ($this->currency !== $money->currency) {
            throw new InvalidArgumentException(
                'Money values must use the same currency.',
            );
        }
    }
}