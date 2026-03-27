<?php

declare(strict_types=1);

namespace App\Service;

use JsonException;

/**
 * Minimal JWT implementation based on HMAC-SHA256.
 */
final class JwtService
{
    /**
     * @param string $secret Signing secret key.
     * @param int $ttl Token lifetime in seconds.
     */
    public function __construct(
        private readonly string $secret,
        private readonly int $ttl,
    ) {}

    /**
     * Creates a signed JWT token for authenticated user.
     *
     * @throws JsonException
     */
    public function createToken(int $userId, string $login): string
    {
        $header = ['alg' => 'HS256', 'typ' => 'JWT'];
        $now    = time();
        $payload = [
            'sub'   => $userId,
            'login' => $login,
            'iat'   => $now,
            'exp'   => $now + $this->ttl,
        ];

        $encodedHeader  = $this->base64UrlEncode(json_encode($header, JSON_THROW_ON_ERROR));
        $encodedPayload = $this->base64UrlEncode(json_encode($payload, JSON_THROW_ON_ERROR));
        $signature      = hash_hmac('sha256', $encodedHeader . '.' . $encodedPayload, $this->secret, true);
        $encodedSign    = $this->base64UrlEncode($signature);

        return $encodedHeader . '.' . $encodedPayload . '.' . $encodedSign;
    }

    /**
     * Validates and parses JWT token.
     *
     * @return array{sub:int|string,login:string,iat:int,exp:int}|null
     *
     * @throws JsonException
     */
    public function parseToken(string $token): ?array
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return null;
        }

        [$header, $payload, $signature] = $parts;
        $expected = $this->base64UrlEncode(hash_hmac('sha256', $header . '.' . $payload, $this->secret, true));

        if (!hash_equals($expected, $signature)) {
            return null;
        }

        $decodedPayload = json_decode($this->base64UrlDecode($payload), true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($decodedPayload)) {
            return null;
        }

        if (($decodedPayload['exp'] ?? 0) < time()) {
            return null;
        }

        return $decodedPayload;
    }

    /**
     * Encodes data using base64url format.
     */
    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    /**
     * Decodes base64url-encoded string.
     */
    private function base64UrlDecode(string $data): string
    {
        return base64_decode(strtr($data, '-_', '+/'), true) ?: '';
    }
}
