<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

function respond(int $status, array $body): never
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    respond(405, ['error' => 'Method not allowed.']);
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
$password = $_POST['password'] ?? null;

if ($id === false || $id === null || $id < 1 || !is_string($password) || $password === '') {
    respond(400, ['error' => 'Invalid id or password.']);
}

require_once __DIR__ . '/../../db.php';

try {
    $pdo = user_db();
    $stmt = $pdo->prepare('SELECT passwd FROM users WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $user = $stmt->fetch();

    if (!$user || !hash_equals($user['passwd'], $password)) { // タイミング攻撃への対策。
        respond(403, ['error' => 'ID or password is incorrect.']);
    }

    $stmt = $pdo->prepare('DELETE FROM users WHERE id = :id AND passwd = :passwd');
    $stmt->execute(['id' => $id, 'passwd' => $user['passwd']]);

    respond(200, ['res' => true]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    respond(500, ['error' => 'Database operation failed.']);
}
