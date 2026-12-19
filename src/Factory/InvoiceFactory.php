<?php

declare(strict_types=1);

namespace Asterios\Invoice\Factory;

use Asterios\Invoice\Data\InvoiceData;
use Asterios\Invoice\Invoice;

final class InvoiceFactory
{
    public function createFromData(InvoiceData $data): Invoice
    {
        return new Invoice(
            number: $data->number,
            issueDate: $data->issueDate,
            seller: $data->seller,
            buyer: $data->buyer,
            items: $data->items,
            dueDate: $data->dueDate,
            payment: $data->payment,
            totals: $data->totals,
            buyerReference: $data->buyerReference,
            profile: $data->profile,
            format: $data->format,
            specificationVersion: $data->specificationVersion,
            additionalData: $data->additionalData,
        );
    }
}
