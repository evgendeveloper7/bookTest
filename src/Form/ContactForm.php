<?php

declare(strict_types=1);

namespace App\Form;

use App\Core\Validator;

/**
 * Form model for contact create/update requests.
 */
final class ContactForm
{
    /**
     * @var array{first_name:string,last_name:string,phone:string,email:string}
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
            'first_name' => trim((string) ($post['first_name'] ?? '')),
            'last_name'  => trim((string) ($post['last_name'] ?? '')),
            'phone'      => trim((string) ($post['phone'] ?? '')),
            'email'      => trim((string) ($post['email'] ?? '')),
        ];
    }

    /**
     * Validates contact form fields.
     */
    public function validate(): bool
    {
        $isValid = $this->validator->validate($this->data, [
            'first_name' => ['required', 'personName', ['minLength', 2], ['maxLength', 255]],
            'last_name'  => ['required', 'personName', ['minLength', 2], ['maxLength', 255]],
            'phone'      => ['required', 'phone'],
            'email'      => ['required', 'email'],
        ]);

        $this->errors = $this->validator->getFirstErrors();
        return $isValid;
    }

    /**
     * @return array{first_name:string,last_name:string,phone:string,email:string}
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
