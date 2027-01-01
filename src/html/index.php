<?php
declare(strict_types=1);

require_once __DIR__ . '/../db.php';

try {
    $pdo = user_db();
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