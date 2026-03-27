<?php

declare(strict_types=1);

namespace App\Repository;

use PDO;

/**
 * Data access layer for `users` table.
 */
final class UserRepository
{
    /**
     * @param PDO $db Database connection.
     */
    public function __construct(
        private readonly PDO $db,
    ) {}

    /**
     * Creates a user record.
     */
    public function create(string $login, string $email, string $passwordHash): bool
    {
        $sql = 'INSERT INTO users (login, email, password_hash) VALUES (:login, :email, :password_hash)';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':login'         => $login,
            ':email'         => $email,
            ':password_hash' => $passwordHash,
        ]);
    }

    /**
     * Finds user by login.
     *
     * @return array<string,mixed>|null
     */
    public function findByLogin(string $login): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE login = :login LIMIT 1');
        $stmt->execute([':login' => $login]);
        $result = $stmt->fetch();

        return is_array($result) ? $result : null;
    }

    /**
     * Finds user by email.
     *
     * @return array<string,mixed>|null
     */
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $result = $stmt->fetch();

        return is_array($result) ? $result : null;
    }

    /**
     * Finds user by login or email.
     *
     * @return array<string,mixed>|null
     */
    public function findByLoginOrEmail(string $value): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE login = :login OR email = :email LIMIT 1');
        $stmt->execute([
            ':login' => $value,
            ':email' => $value,
        ]);
        $result = $stmt->fetch();

        return is_array($result) ? $result : null;
    }
}
