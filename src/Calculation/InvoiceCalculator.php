<?php

declare(strict_types=1);

namespace Asterios\Invoice\Calculation;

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
         *     rate: string,
         *     taxableAmount: string
         * }> $taxGroups
         */
        $taxGroups = [];

        $lineTotal = new Money('0.00');

        foreach ($items as $item) {
            $lineNetAmount = $this->decimalCalculator->round($this->decimalCalculator->multiply($item->quantity, $item->unitPrice), 2);

            $lineNetMoney = new Money($lineNetAmount);

            $lineTotal = $lineTotal->add($lineNetMoney);

            $calculatedItems[] = new CalculatedItem(item: $item, lineNetAmount: $lineNetAmount,);

            $taxKey = $item->tax->category . ':' . $item->tax->rate;

            if (!isset($taxGroups[$taxKey])) {
                $taxGroups[$taxKey] = [
                    'category' => $item->tax->category,
                    'rate' => $item->tax->rate,
                    'taxableAmount' => '0.00',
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
            $taxRateFactor = $this->decimalCalculator->multiply($taxGroup['rate'], '0.01');

            $taxAmount = (new Money(
                $this->decimalCalculator->round($this->decimalCalculator->multiply($taxGroup['taxableAmount'], $taxRateFactor), 2),
            ))->amount();
            
            $taxMoney = new Money($taxAmount);

            $taxTotal = $taxTotal->add($taxMoney);

            $taxSummaries[] = new TaxSummary(
                category: $taxGroup['category'],
                rate: $taxGroup['rate'],
                taxableAmount: $taxGroup['taxableAmount'],
                taxAmount: $taxAmount,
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
}
