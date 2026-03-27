<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Generic rule-based input validator.
 *
 * Rules are configured per field and mapped to `validate{RuleName}` methods.
 * Example: `required`, `email`, `phone`, `personName`.
 */
final class Validator
{
    /**
     * @var array<string, list<string>> Collected validation errors by field.
     */
    private array $errors = [];

    /**
     * Validates incoming data against rule definitions.
     *
     * @param array<string,mixed> $data
     * @param array<string, list<string|array<int,mixed>>> $rules
     */
    public function validate(array $data, array $rules): bool
    {
        $this->errors = [];

        foreach ($rules as $field => $fieldRules) {
            $value = $data[$field] ?? null;

            foreach ($fieldRules as $rule) {
                if (is_array($rule)) {
                    $ruleName = $rule[0];
                    $params   = array_slice($rule, 1);
                } else {
                    $ruleName = $rule;
                    $params   = [];
                }

                $method = 'validate' . ucfirst($ruleName);
                if (method_exists($this, $method)) {
                    $this->$method($field, $value, ...$params);
                }
            }
        }

        return empty($this->errors);
    }

    /**
     * @return array<string, list<string>>
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /**
     * @return array<string, string> First error for each field.
     */
    public function getFirstErrors(): array
    {
        $first = [];
        foreach ($this->errors as $field => $messages) {
            $first[$field] = $messages[0];
        }

        return $first;
    }

    /**
     * Adds validation error for field.
     */
    private function addError(string $field, string $message): void
    {
        $this->errors[$field][] = $message;
    }

    private function validateRequired(string $field, mixed $value): void
    {
        if ($value === null || $value === '') {
            $this->addError($field, "Це поле є обов'язковим.");
        }
    }

    private function validateEmail(string $field, mixed $value): void
    {
        if ($value !== null && $value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->addError($field, 'Невірний формат електронної пошти.');
        }
    }

    private function validateMaxLength(string $field, mixed $value, int $max): void
    {
        if ($value !== null && mb_strlen((string) $value) > $max) {
            $this->addError($field, "Поле не повинно перевищувати {$max} символів.");
        }
    }

    private function validateMinLength(string $field, mixed $value, int $min): void
    {
        if ($value !== null && $value !== '' && mb_strlen((string) $value) < $min) {
            $this->addError($field, "Поле повинно містити не менше {$min} символів.");
        }
    }

    private function validateAlphanumeric(string $field, mixed $value): void
    {
        if ($value !== null && $value !== '' && !preg_match('/^[a-zA-Z0-9]+$/', (string) $value)) {
            $this->addError($field, 'Допускаються тільки латинські літери та цифри.');
        }
    }

    private function validatePassword(string $field, mixed $value): void
    {
        if ($value === null || $value === '') {
            return;
        }

        $val = (string) $value;

        if (mb_strlen($val) < 6) {
            $this->addError($field, 'Пароль повинен містити не менше 6 символів.');
            return;
        }

        if (!preg_match('/[a-z]/', $val)) {
            $this->addError($field, 'Пароль повинен містити малі літери.');
        }

        if (!preg_match('/[A-Z]/', $val)) {
            $this->addError($field, 'Пароль повинен містити великі літери.');
        }

        if (!preg_match('/[0-9]/', $val)) {
            $this->addError($field, 'Пароль повинен містити цифри.');
        }
    }

    private function validatePhone(string $field, mixed $value): void
    {
        if ($value !== null && $value !== '' && !preg_match('/^\+380 \(\d{2}\) \d{3}\-\d{2}\-\d{2}$/', (string) $value)) {
            $this->addError($field, 'Невірний формат номера. Використовуйте +380 (XX) XXX-XX-XX.');
        }
    }

    private function validatePersonName(string $field, mixed $value): void
    {
        if ($value === null || $value === '') {
            return;
        }

        if (!preg_match("/^[\\p{L}'\\-\\s]+$/u", (string) $value)) {
            $this->addError($field, 'Поле може містити тільки літери, пробіли, апостроф і дефіс.');
        }
    }
}
