<?php

declare(strict_types=1);

namespace App\Service;

use App\Repository\UserRepository;

/**
 * Handles registration and authentication use-cases.
 */
final class AuthService
{
    /**
     * @param UserRepository $users User persistence access.
     * @param JwtService $jwt Token generator service.
     */
    public function __construct(
        private readonly UserRepository $users,
        private readonly JwtService $jwt,
    ) {}

    /**
     * Registers a new user when login and email are unique.
     */
    public function register(string $login, string $email, string $password): bool
    {
        if ($this->users->findByLogin($login) !== null || $this->users->findByEmail($email) !== null) {
            return false;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        return $this->users->create($login, $email, $hash);
    }

    /**
     * Authenticates user by login/email and password.
     *
     * @return string|null Signed JWT token or null when credentials are invalid.
     */
    public function login(string $loginOrEmail, string $password): ?string
    {
        $user = $this->users->findByLoginOrEmail($loginOrEmail);
        if ($user === null) {
            return null;
        }

        if (!password_verify($password, $user['password_hash'])) {
            return null;
        }

        return $this->jwt->createToken((int) $user['id'], (string) $user['login']);
    }
}
