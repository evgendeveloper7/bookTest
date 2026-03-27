<?php

declare(strict_types=1);

namespace App\Repository;

use PDO;

/**
 * Data access layer for `contacts` table.
 */
final class ContactRepository
{
    /**
     * @param PDO $db Database connection.
     */
    public function __construct(
        private readonly PDO $db,
    ) {}

    /**
     * Returns all contacts for a specific owner.
     *
     * @return list<array<string,mixed>>
     */
    public function allByUserId(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM contacts WHERE user_id = :user_id ORDER BY id DESC');
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    /**
     * Finds a contact by id that belongs to user.
     *
     * @return array<string,mixed>|null
     */
    public function findByIdAndUserId(int $id, int $userId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM contacts WHERE id = :id AND user_id = :user_id LIMIT 1');
        $stmt->execute([
            ':id'      => $id,
            ':user_id' => $userId,
        ]);
        $result = $stmt->fetch();

        return is_array($result) ? $result : null;
    }

    /**
     * Creates contact and returns new id.
     *
     * @param array{
     *     first_name:string,
     *     last_name:string,
     *     phone:string,
     *     email:string|null,
     *     image:string|null
     * } $data
     */
    public function create(int $userId, array $data): int
    {
        $sql = 'INSERT INTO contacts (user_id, first_name, last_name, phone, email, image) 
                VALUES (:user_id, :first_name, :last_name, :phone, :email, :image)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':user_id'    => $userId,
            ':first_name' => $data['first_name'],
            ':last_name'  => $data['last_name'],
            ':phone'      => $data['phone'],
            ':email'      => $data['email'] ?: null,
            ':image'      => $data['image'] ?: null,
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Updates existing user-owned contact.
     *
     * @param array{
     *     first_name:string,
     *     last_name:string,
     *     phone:string,
     *     email:string|null,
     *     image:string|null
     * } $data
     */
    public function update(int $id, int $userId, array $data): bool
    {
        $sql = 'UPDATE contacts 
                SET first_name = :first_name, last_name = :last_name, phone = :phone, email = :email, image = :image
                WHERE id = :id AND user_id = :user_id';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id'         => $id,
            ':user_id'    => $userId,
            ':first_name' => $data['first_name'],
            ':last_name'  => $data['last_name'],
            ':phone'      => $data['phone'],
            ':email'      => $data['email'] ?: null,
            ':image'      => $data['image'] ?: null,
        ]);
    }

    /**
     * Deletes user-owned contact by id.
     */
    public function delete(int $id, int $userId): bool
    {
        $stmt = $this->db->prepare('DELETE FROM contacts WHERE id = :id AND user_id = :user_id');
        return $stmt->execute([
            ':id'      => $id,
            ':user_id' => $userId,
        ]);
    }
}
