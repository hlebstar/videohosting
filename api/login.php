<?php
session_start();
require_once __DIR__ . '/../functions/database.php';
require_once __DIR__ . '/../functions/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Метод не поддерживается'], 405);
}

$data = json_decode(file_get_contents('php://input'), true) ?? $_POST;

$login = trim($data['login'] ?? '');
$pass  = $data['pass'] ?? '';

if ($login === '' || $pass === '') {
    jsonResponse(['error' => 'Заполните все поля'], 422);
}

$pdo = getDB();
$stmt = $pdo->prepare("SELECT * FROM users WHERE login = ? OR email = ?");
$stmt->execute([$login, $login]);
$user = $stmt->fetch();

if (!$user || !password_verify($pass, $user['password'])) {
    jsonResponse(['error' => 'Неверный логин или пароль'], 401);
}

$_SESSION['user_id']    = $user['id'];
$_SESSION['user_name']  = $user['login'];
$_SESSION['user_email'] = $user['email'];
$_SESSION['user_role']  = $user['role'];

jsonResponse([
    'ok'   => true,
    'user' => [
        'id'    => $user['id'],
        'login' => $user['login'],
        'email' => $user['email'],
        'role'  => $user['role']
    ]
]);