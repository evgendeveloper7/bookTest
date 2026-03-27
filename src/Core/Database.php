<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;

/**
 * Provides a shared PDO connection instance for the application.
 *
 * This class implements a simple singleton-like access pattern for
 * the database connection configured in `config/app.php`.
 */
final class Database
{
    /**
     * Shared PDO instance reused across the current PHP process.
     */
    private static ?PDO $instance = null;

    /**
     * Hidden constructor to prevent direct instantiation.
     */
    private function __construct()
    {
    }

    /**
     * Returns a configured PDO instance.
     *
     * @param array{
     *     host:string,
     *     port:string,
     *     dbname:string,
     *     username:string,
     *     password:string,
     *     charset?:string
     * } $config Database connection configuration.
     *
     * @throws PDOException When the connection cannot be established.
     */
    public static function getInstance(array $config): PDO
    {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                $config['host'],
                $config['port'],
                $config['dbname'],
                $config['charset'] ?? 'utf8mb4',
            );

            self::$instance = new PDO($dsn, $config['username'], $config['password'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        }

        return self::$instance;
    }
}
