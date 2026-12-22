<?php

declare(strict_types=1);

namespace Asterios\Invoice\Calculation;

use Asterios\Invoice\Exception\InvoiceTaxCalculationException;
use Asterios\Invoice\Model\Item;
use Asterios\Invoice\Model\Money;
use Asterios\Invoice\Model\Totals;

final readonly class InvoiceCalculator
{
    public function __construct(private DecimalCalculator $decimalCalculator = new DecimalCalculator())
    {
    }

    /**
     * Calculates invoice items, tax summaries and totals.
     *
     * @param list<Item> $items
     */
    public function calculate(array $items): CalculationResult
    {
        /** @var list<CalculatedItem> $calculatedItems */
        $calculatedItems = [];

        /** @var array<string, array{
         *     category: string,
         *     rate: ?string,
         *     taxableAmount: string,
         *     exemptionReasonCode: ?string,
         *     exemptionReason: ?string
         * }> $taxGroups
         */
        $taxGroups = [];

        $lineTotal = new Money('0.00');

        foreach ($items as $item) {
            if (!in_array($item->tax->category, ['S', 'Z', 'E', 'AE', 'G', 'K', 'O'], true)) {
                throw new InvoiceTaxCalculationException(
                    sprintf('Unsupported tax category "%s".', $item->tax->category),
                );
            }

            $category = $item->tax->category;
            $rate = $this->normalizeTaxRate($item->tax->rate);

            if ($rate !== null) {
                $rate = (new Money($rate))->amount();
            }

            if ($category === 'O') {
                if ($rate !== null) {
                    throw new InvoiceTaxCalculationException('Tax category "O" must not have a tax rate.',);
                }
            } elseif ($category === 'S') {
                if ($rate === null || (new Money($rate))->amount() === '0.00') {
                    throw new InvoiceTaxCalculationException('Standard VAT category "S" requires a tax rate greater than zero.',);
                }
            } elseif ($rate === null || (new Money($rate))->amount() !== '0.00') {
                throw new InvoiceTaxCalculationException(
                    sprintf('Tax category "%s" requires a zero tax rate.', $category),
                );
            }

            $lineNetAmount = $this->decimalCalculator->round($this->decimalCalculator->multiply($item->quantity, $item->unitPrice), 2);

            $lineNetMoney = new Money($lineNetAmount);

            $lineTotal = $lineTotal->add($lineNetMoney);

            $calculatedItems[] = new CalculatedItem(item: $item, lineNetAmount: $lineNetAmount,);

            $taxKey = hash('sha256', serialize([
                $category,
                $rate,
                $item->tax->exemptionReasonCode,
                $item->tax->exemptionReason,
            ]));

            if (!isset($taxGroups[$taxKey])) {
                $taxGroups[$taxKey] = [
                    'category' => $category,
                    'rate' => $rate,
                    'taxableAmount' => '0.00',
                    'exemptionReasonCode' => $item->tax->exemptionReasonCode,
                    'exemptionReason' => $item->tax->exemptionReason,
                ];
            }

            $taxableAmount = new Money($taxGroups[$taxKey]['taxableAmount'],);

            $taxGroups[$taxKey]['taxableAmount'] = $taxableAmount->add($lineNetMoney)
                ->amount();
        }

        /** @var list<TaxSummary> $taxSummaries */
        $taxSummaries = [];

        $taxTotal = new Money('0.00');

        foreach ($taxGroups as $taxGroup) {
            if ($taxGroup['category'] === 'S') {
                $rate = $taxGroup['rate'];

                if ($rate === null) {
                    throw new InvoiceTaxCalculationException(
                        'Standard VAT category "S" requires a tax rate.',
                    );
                }

                $taxRateFactor = $this->decimalCalculator->multiply($rate, '0.01');

                $taxAmount = (new Money(
                    $this->decimalCalculator->round($this->decimalCalculator->multiply($taxGroup['taxableAmount'], $taxRateFactor), 2),
                ))->amount();
            } else {
                $taxAmount = '0.00';
            }

            $taxMoney = new Money($taxAmount);

            $taxTotal = $taxTotal->add($taxMoney);

            $taxSummaries[] = new TaxSummary(
                category: $taxGroup['category'],
                rate: $taxGroup['rate'],
                taxableAmount: $taxGroup['taxableAmount'],
                taxAmount: $taxAmount,
                exemptionReasonCode: $taxGroup['exemptionReasonCode'],
                exemptionReason: $taxGroup['exemptionReason'],
            );
        }

        $taxExclusiveTotal = $lineTotal;
        $taxInclusiveTotal = $taxExclusiveTotal->add($taxTotal);

        $totals = new Totals(
            lineTotal: $lineTotal->amount(),
            taxExclusiveTotal: $taxExclusiveTotal->amount(),
            taxTotal: $taxTotal->amount(),
            taxInclusiveTotal: $taxInclusiveTotal->amount(),
            payableTotal: $taxInclusiveTotal->amount(),
        );

        return new CalculationResult(
            items: $calculatedItems,
            taxSummaries: $taxSummaries,
            totals: $totals,
        );
    }

    private function normalizeTaxRate(?string $rate): ?string
    {
        if ($rate === null) {
            return null;
        }

        if (!preg_match('/^\d+(?:\.\d{1,2})?$/', $rate)) {
            throw new InvoiceTaxCalculationException(sprintf('Invalid tax rate "%s".', $rate),);
        }

        [$integerPart, $fractionalPart] = array_pad(explode('.', $rate, 2), 2, '0');

        return $integerPart . '.' . str_pad($fractionalPart, 2, '0');
    }
}
