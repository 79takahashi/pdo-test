<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

function respond(int $status, array $body): never
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    respond(405, ['error' => 'Method not allowed.']);
}

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id < 1) {
    respond(400, ['error' => 'Invalid id.']);
}

require_once __DIR__ . '/../../db.php';

try {
    $pdo = user_db();
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $user = $stmt->fetch();

    if (!$user) {
        respond(404, ['error' => 'User not found.']);
    }

    $user['id'] = (int) $user['id'];
    $user['point'] = (int) $user['point'];
    respond(200, ['res' => $user]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    respond(500, ['error' => 'Database operation failed.']);
}
