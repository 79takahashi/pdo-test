<?php
declare(strict_types=1);

require_once __DIR__ . '/init.php';

function config_value(
    string $key,
    ?string $default = null
): string {
    $value = $_ENV[$key]
        ?? $_SERVER[$key]
        ?? getenv($key);

    if ($value === false || $value === null || $value === '') {
        if ($default !== null) {
            return $default;
        }

        throw new RuntimeException(
            "Missing configuration: {$key}"
        );
    }

    return (string)$value;
}

function user_db(): PDO
{
    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        config_value('DB_HOST', 'db'),
        config_value('DB_PORT', '3306'),
        config_value('DB_NAME')
    );

    return new PDO(
        $dsn,
        config_value('DB_USER'),
        config_value('DB_PASSWORD'),
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
}