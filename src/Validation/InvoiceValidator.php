<?php

declare(strict_types=1);

namespace Asterios\Invoice\Validation;

use Asterios\Invoice\Invoice;
use Asterios\Invoice\Model\Tax;

final class InvoiceValidator
{
    public function validate(Invoice $invoice): ValidationResult
    {
        $violations = [];

        if (trim($invoice->number) === '') {
            $violations[] = new ValidationError(
                code: 'invoice.number.required',
                message: 'Invoice number is required.',
                path: 'number',
            );
        }

        if ($invoice->items === []) {
            $violations[] = new ValidationError(
                code: 'invoice.items.required',
                message: 'At least one invoice item is required.',
                path: 'items',
            );
        }

        if (trim($invoice->seller->name) === '') {
            $violations[] = new ValidationError(
                code: 'invoice.seller.name.required',
                message: 'Seller name is required.',
                path: 'seller.name',
            );
        }

        if (trim($invoice->buyer->name) === '') {
            $violations[] = new ValidationError(
                code: 'invoice.buyer.name.required',
                message: 'Buyer name is required.',
                path: 'buyer.name',
            );
        }

        foreach ($invoice->items as $index => $item) {
            if (trim($item->description) === '') {
                $violations[] = new ValidationError(
                    code: 'invoice.item.description.required',
                    message: 'Item description is required.',
                    path: sprintf('items.%d.description', $index),
                );
            }

            if (!$this->isPositiveDecimal($item->quantity)) {
                $violations[] = new ValidationError(
                    code: 'invoice.item.quantity.positive',
                    message: 'Item quantity must be greater than zero.',
                    path: sprintf('items.%d.quantity', $index),
                );
            }

            if (!$this->isNonNegativeDecimal($item->unitPrice)) {
                $violations[] = new ValidationError(
                    code: 'invoice.item.unit_price.non_negative',
                    message: 'Item unit price must not be negative.',
                    path: sprintf('items.%d.unitPrice', $index),
                );
            }

            $violations = [
                ...$violations,
                ...$this->validateTax(
                    $item->tax,
                    sprintf('items.%d.tax', $index),
                ),
            ];
        }

        return new ValidationResult($violations);
    }

    private function isPositiveDecimal(string $value): bool
    {
        if (!$this->isValidDecimal($value)) {
            return false;
        }

        if (str_starts_with($value, '-')) {
            return false;
        }

        return preg_match('/[1-9]/', $value) === 1;
    }

    private function isNonNegativeDecimal(string $value): bool
    {
        if (!$this->isValidDecimal($value)) {
            return false;
        }

        if (str_starts_with($value, '-')) {
            return preg_match('/[1-9]/', $value) !== 1;
        }

        return true;
    }

    private function isValidDecimal(string $value): bool
    {
        return preg_match('/^-?\d+(?:\.\d+)?$/', $value) === 1;
    }

    /**
     * @return list<ValidationError>
     */
    private function validateTax(Tax $tax, string $path): array
    {
        $violations = [];

        $supportedCategories = ['S', 'Z', 'E', 'AE', 'G', 'K', 'O'];

        if (!in_array($tax->category, $supportedCategories, true)) {
            $violations[] = new ValidationError(
                code: 'invoice.tax.category.unsupported',
                message: sprintf(
                    'Unsupported tax category "%s".',
                    $tax->category,
                ),
                path: sprintf('%s.category', $path),
            );

            return $violations;
        }

        if ($tax->category === 'O') {
            if ($tax->rate !== null) {
                $violations[] = new ValidationError(
                    code: 'invoice.tax.rate.not_allowed',
                    message: 'Tax rate must be null for category O.',
                    path: sprintf('%s.rate', $path),
                );
            }

            return $violations;
        }

        if ($tax->rate === null || !$this->isValidDecimal($tax->rate)) {
            $violations[] = new ValidationError(
                code: 'invoice.tax.rate.invalid',
                message: 'Tax rate must be a valid decimal value.',
                path: sprintf('%s.rate', $path),
            );

            return $violations;
        }

        $hasNonZeroDigit = preg_match('/[1-9]/', $tax->rate) === 1;
        $isNegative = str_starts_with($tax->rate, '-');

        if ($tax->category === 'S' && ($isNegative || !$hasNonZeroDigit)) {
            $violations[] = new ValidationError(
                code: 'invoice.tax.rate.positive',
                message: 'Tax rate must be greater than zero for category S.',
                path: sprintf('%s.rate', $path),
            );
        }

        if (
            $hasNonZeroDigit
            && in_array($tax->category, ['Z', 'E', 'AE', 'G', 'K'], true)
        ) {
            $violations[] = new ValidationError(
                code: 'invoice.tax.rate.zero',
                message: sprintf(
                    'Tax rate must be zero for category %s.',
                    $tax->category,
                ),
                path: sprintf('%s.rate', $path),
            );
        }

        return $violations;
    }
}