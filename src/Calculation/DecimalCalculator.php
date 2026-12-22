<?php

declare(strict_types=1);

namespace Asterios\Invoice\Calculation;

use Asterios\Invoice\Exception\InvoiceDecimalCalculatorException;

final class DecimalCalculator
{
    /**
     * Multiplies two decimal numbers without using floating-point arithmetic.
     *
     * @param string $left
     * @param string $right
     *
     * @return string Exact product without unnecessary trailing zeroes.
     */
    public function multiply(string $left, string $right): string
    {
        $leftParts = $this->parseDecimal($left);
        $rightParts = $this->parseDecimal($right);

        $leftDigits = $leftParts['digits'];
        $rightDigits = $rightParts['digits'];

        $product = $this->multiplyIntegers($leftDigits, $rightDigits);

        $scale = $leftParts['scale'] + $rightParts['scale'];

        return $this->formatDecimal($product, $scale, $leftParts['negative'] xor $rightParts['negative']);
    }

    /**
     * Rounds a decimal number using half-up rounding.
     *
     * @param string $value
     * @param int    $scale Number of decimal places.
     *
     * @return string Rounded decimal number.
     * @throws InvoiceDecimalCalculatorException
     */
    public function round(string $value, int $scale): string
    {
        if ($scale < 0)
        {
            throw new InvoiceDecimalCalculatorException('Scale must not be negative.',);
        }

        $parts = $this->parseDecimal($value);
        $digits = $parts['digits'];
        $currentScale = $parts['scale'];

        if ($currentScale <= $scale)
        {
            return $this->formatDecimal($digits, $currentScale, $parts['negative']);
        }

        $removeDigits = $currentScale - $scale;

        $length = strlen($digits);

        if ($length <= $removeDigits)
        {
            $digits = str_pad($digits, $removeDigits + 1, '0', STR_PAD_LEFT);
        }

        $cutPosition = strlen($digits) - $removeDigits;

        $keptDigits = substr($digits, 0, $cutPosition);
        $removedDigits = substr($digits, $cutPosition);

        if ($removedDigits[0] >= '5')
        {
            $keptDigits = $this->addOne($keptDigits);
        }

        return $this->formatDecimal($keptDigits, $scale, $parts['negative']);
    }

    /**
     * @return array{digits: string, scale: int, negative: bool}
     * @throws InvoiceDecimalCalculatorException
     */
    private function parseDecimal(string $value): array
    {
        $value = trim($value);

        if (!preg_match('/^([+-]?)(\d+)(?:\.(\d+))?$/', $value, $matches))
        {
            throw new InvoiceDecimalCalculatorException(sprintf('Invalid decimal value "%s".', $value),);
        }

        $negative = $matches[1] === '-';
        $integer = $matches[2];
        $fraction = $matches[3] ?? '';

        $digits = ltrim($integer . $fraction, '0');

        if ($digits === '')
        {
            $digits = '0';
        }

        return [
            'digits' => $digits,
            'scale' => strlen($fraction),
            'negative' => $negative && $digits !== '0',
        ];
    }

    private function multiplyIntegers(string $left, string $right): string
    {
        $leftLength = strlen($left);
        $rightLength = strlen($right);

        $result = array_fill(0, $leftLength + $rightLength, 0);

        for ($i = $leftLength - 1; $i >= 0; --$i)
        {
            for ($j = $rightLength - 1; $j >= 0; --$j)
            {
                $position = $i + $j + 1;

                $product = ((int) $left[$i] * (int) $right[$j]) + $result[$position];

                $result[$position] = $product % 10;
                $result[$position - 1] += intdiv($product, 10);
            }
        }

        return ltrim(implode('', $result), '0') ?: '0';
    }

    private function addOne(string $digits): string
    {
        $length = strlen($digits);

        for ($i = $length - 1; $i >= 0; --$i)
        {
            if ($digits[$i] !== '9')
            {
                $digits[$i] = (string) ((int) $digits[$i] + 1);

                return $digits;
            }

            $digits[$i] = '0';
        }

        return '1' . $digits;
    }

    private function formatDecimal(string $digits, int $scale, bool $negative,): string
    {
        $digits = ltrim($digits, '0');

        if ($digits === '')
        {
            $digits = '0';
        }

        if ($scale > 0)
        {
            $digits = str_pad($digits, $scale + 1, '0', STR_PAD_LEFT);

            $integer = substr($digits, 0, -$scale);
            $fraction = substr($digits, -$scale);

            $fraction = rtrim($fraction, '0');

            $result = $fraction === '' ? $integer : $integer . '.' . $fraction;
        }
        else
        {
            $result = $digits;
        }

        return $negative && $result !== '0' ? '-' . $result : $result;
    }
}
