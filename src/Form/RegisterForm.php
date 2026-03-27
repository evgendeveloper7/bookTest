<?php

declare(strict_types=1);

namespace App\Form;

use App\Core\Validator;

/**
 * Form model for user registration.
 */
final class RegisterForm
{
    /**
     * @var array{login:string,email:string,password:string}
     */
    private array $data = [];
    /**
     * @var array<string,string>
     */
    private array $errors = [];

    /**
     * @param Validator $validator Generic validator service.
     */
    public function __construct(
        private readonly Validator $validator,
    ) {}

    /**
     * Loads and normalizes POST payload.
     *
     * @param array<string,mixed> $post
     */
    public function loadFromPost(array $post): void
    {
        $this->data = [
            'login'    => trim((string) ($post['login'] ?? '')),
            'email'    => trim((string) ($post['email'] ?? '')),
            'password' => (string) ($post['password'] ?? ''),
        ];
    }

    /**
     * Validates registration fields.
     */
    public function validate(): bool
    {
        $isValid = $this->validator->validate($this->data, [
            'login'    => ['required', 'alphanumeric', ['maxLength', 16]],
            'email'    => ['required', 'email'],
            'password' => ['required', 'password'],
        ]);

        $this->errors = $this->validator->getFirstErrors();
        return $isValid;
    }

    /**
     * @return array{login:string,email:string,password:string}
     */
    public function data(): array
    {
        return $this->data;
    }

    /**
     * @return array<string,string>
     */
    public function errors(): array
    {
        return $this->errors;
    }
}
