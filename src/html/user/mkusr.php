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

$username = $_POST['username'] ?? null;
$password = $_POST['password'] ?? null;
$point = filter_var($_POST['point'] ?? null, FILTER_VALIDATE_INT);
$usernameLength = is_string($username) ? preg_match_all('/./us', trim($username)) : false;

if (
    !is_string($username)
    || trim($username) === ''
    || $usernameLength === false
    || $usernameLength < 1
    || $usernameLength > 50
    || !is_string($password)
    || $password === ''
    || $point === false
) {
    respond(400, ['error' => 'Invalid username, password, or point.']);
}

require_once __DIR__ . '/../../db.php';

try {
    $pdo = user_db();
    $stmt = $pdo->prepare(
        'INSERT INTO users (username, passwd, point) VALUES (:username, :passwd, :point)'
    );
    $stmt->execute([
        'username' => trim($username),
        'passwd' => $password,
        'point' => $point,
    ]);

    respond(200, ['res' => ['id' => (int) $pdo->lastInsertId()]]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    respond(500, ['error' => 'Database operation failed.']);
}
