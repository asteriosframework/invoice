<?php

declare(strict_types=1);

namespace Asterios\Invoice\Validation;

use Asterios\Invoice\Exception\InvoiceValidationException;

final readonly class ValidationError
{
    public const string SEVERITY_ERROR = 'error';

    public const string SEVERITY_WARNING = 'warning';

    /**
     * @param string $code
     * @param string $message
     * @param string|null $path
     * @param string $severity
     *
     * @throws InvoiceValidationException
     */
    public function __construct(
        public string $code,
        public string $message,
        public ?string $path = null,
        public string $severity = self::SEVERITY_ERROR,
    ) {
        if (!in_array($severity, [
            self::SEVERITY_ERROR,
            self::SEVERITY_WARNING,
        ], true)) {
            throw new InvoiceValidationException(sprintf('Invalid validation severity "%s".', $severity),);
        }
    }
}