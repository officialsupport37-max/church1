<?php

declare(strict_types=1);

namespace App\Core;

class Validator
{
    private array $errors = [];

    /**
     * Validate that a field is not empty (not null and not empty string).
     */
    public function required(string $field, mixed $value): self
    {
        if ($value === null || $value === '') {
            $this->errors[$field] = "The {$field} field is required.";
        }

        return $this;
    }

    /**
     * Validate that a field contains a valid email address.
     */
    public function email(string $field, string $value): self
    {
        if (filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
            $this->errors[$field] = "The {$field} field must be a valid email address.";
        }

        return $this;
    }

    /**
     * Validate that a field's value meets a minimum character length.
     */
    public function minLength(string $field, string $value, int $min): self
    {
        if (mb_strlen($value) < $min) {
            $this->errors[$field] = "The {$field} field must be at least {$min} characters.";
        }

        return $this;
    }

    /**
     * Validate that a field's value does not exceed a maximum character length.
     */
    public function maxLength(string $field, string $value, int $max): self
    {
        if (mb_strlen($value) > $max) {
            $this->errors[$field] = "The {$field} field must not exceed {$max} characters.";
        }

        return $this;
    }

    /**
     * Validate that a field's value is numeric and greater than zero.
     */
    public function positiveNumber(string $field, mixed $value): self
    {
        if (!is_numeric($value) || (float) $value <= 0) {
            $this->errors[$field] = "The {$field} field must be a positive number.";
        }

        return $this;
    }

    /**
     * Sanitize a string by trimming, stripping tags, and escaping HTML entities.
     * Does not add errors.
     */
    public function sanitizeString(string $value): string
    {
        return htmlspecialchars(strip_tags(trim($value)), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Sanitize an email address by trimming and applying FILTER_SANITIZE_EMAIL.
     * Does not add errors.
     */
    public function sanitizeEmail(string $value): string
    {
        return filter_var(trim($value), FILTER_SANITIZE_EMAIL);
    }

    /**
     * Returns true if there are no validation errors.
     */
    public function passes(): bool
    {
        return empty($this->errors);
    }

    /**
     * Returns all validation errors as ['field' => 'error message'].
     */
    public function errors(): array
    {
        return $this->errors;
    }
}
