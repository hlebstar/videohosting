<?php
function jsonResponse($data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function requireAuth(): array {
    if (empty($_SESSION['user_id'])) {
        jsonResponse(['error' => 'Требуется авторизация'], 401);
    }
    return [
        'id'    => $_SESSION['user_id'],
        'login' => $_SESSION['user_name'] ?? '',
        'role'  => $_SESSION['user_role'] ?? 'user',
    ];
}

function requireAdmin(): array {
    $user = requireAuth();
    if ($user['role'] !== 'admin') {
        jsonResponse(['error' => 'Доступ запрещён'], 403);
    }
    return $user;
}