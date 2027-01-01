<?php
declare(strict_types=1);

$envFile = __DIR__ . '/.env';

if (!is_readable($envFile)) {
    throw new RuntimeException('.env is not readable.');
}

$config = parse_ini_file(
    $envFile,
    false,
    INI_SCANNER_RAW
);

if ($config === false) {
    throw new RuntimeException('Failed to parse .env.');
}

foreach ($config as $key => $value) {
    $resolvedValue = preg_replace_callback(
        '/\$\{([A-Za-z_][A-Za-z0-9_]*)\}/',
        static function (array $matches): string {
            $environmentValue = getenv($matches[1]);

            if ($environmentValue === false) {
                throw new RuntimeException(
                    "Missing environment variable: {$matches[1]}"
                );
            }

            return $environmentValue;
        },
        $value
    );

    if ($resolvedValue === null) {
        throw new RuntimeException(
            "Failed to resolve configuration: {$key}"
        );
    }

    $_ENV[$key] = $resolvedValue;
}