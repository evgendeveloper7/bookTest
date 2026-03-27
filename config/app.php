<?php

declare(strict_types=1);


return [
    'db' => [
        'host'     => '127.0.0.1',
        'port'     => '3306',
        'dbname'   => 'phonebook',
        'username' => 'root',
        'password' => '',
        'charset'  => 'utf8mb4',
    ],
    'jwt' => [
        'secret' => '37c11f5c6adf2ed1b3c5d10dc9bf8b533c33c85bc79834d78501f504604b62e823b8ace88955b4abea61ba95e9fda3ea',
        'ttl'    => 86400,
    ],
    'upload' => [
        'maxSize'      => 5 * 1024 * 1024,
        'allowedTypes' => ['image/jpeg', 'image/png'],
        'dir'          => __DIR__ . '/../public/uploads',
    ],
];
