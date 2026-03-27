<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Service\JwtService;

/**
 * Resolves currently authenticated user from JWT cookie.
 */
final class AuthMiddleware
{
    /**
     * @param JwtService $jwt Token parser and verifier.
     */
    public function __construct(
        private readonly JwtService $jwt,
    ) {}

    /**
     * Returns authenticated user identity or null.
     *
     * @return array{id:int,login:string}|null
     */
    public function getUser(): ?array
    {
        $token = $_COOKIE['token'] ?? null;
        if (!is_string($token) || $token === '') {
            return null;
        }

        $payload = $this->jwt->parseToken($token);
        if ($payload === null) {
            return null;
        }

        return [
            'id'    => (int) ($payload['sub'] ?? 0),
            'login' => (string) ($payload['login'] ?? ''),
        ];
    }
}
