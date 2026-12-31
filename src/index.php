<?php
declare(strict_types=1);

$dsn = sprintf(
    'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
    getenv('DB_HOST') ?: 'db',
    getenv('DB_PORT') ?: '3306',
    getenv('DB_NAME') ?: 'test_db'
);

$user = getenv('DB_USER') ?: 'Nuser';
$password = getenv('DB_PASSWORD') ?: '';

try {
    $pdo = new PDO(
        $dsn,
        $user,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

    $stmt = $pdo->query('SELECT VERSION() AS version');
    $result = $stmt->fetch();

} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Database connection failed.');
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>PDO Test</title>
</head>
<body>
    <h1>PDO接続成功！</h1>
    <p>
        MySQL Version:
        <?= htmlspecialchars($result['version'], ENT_QUOTES, 'UTF-8') ?>
    </p>
</body>
</html>