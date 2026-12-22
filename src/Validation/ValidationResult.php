<?php

declare(strict_types=1);

namespace Asterios\Invoice\Validation;

final readonly class ValidationResult
{
    /**
     * @param list<ValidationError> $violations
     */
    public function __construct(
        private array $violations,
    ) {
    }

    public function isValid(): bool
    {
        return !$this->hasErrors();
    }

    public function hasErrors(): bool
    {
        return $this->errors() !== [];
    }

    public function hasWarnings(): bool
    {
        return $this->warnings() !== [];
    }

    /**
     * @return list<ValidationError>
     */
    public function errors(): array
    {
        return array_values(
            array_filter($this->violations, static fn(ValidationError $violation): bool => $violation->severity === ValidationError::SEVERITY_ERROR)
        );
    }

    /**
     * @return list<ValidationError>
     */
    public function warnings(): array
    {
        return array_values(
            array_filter($this->violations, static fn(ValidationError $violation): bool => $violation->severity === ValidationError::SEVERITY_WARNING)
        );
    }

    /**
     * @return list<ValidationError>
     */
    public function all(): array
    {
        return $this->violations;
    }
}