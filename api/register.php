<?php
session_start();
require_once __DIR__ . '/../functions/database.php';
require_once __DIR__ . '/../functions/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Метод не поддерживается'], 405);
}

$data = json_decode(file_get_contents('php://input'), true) ?? $_POST;

$login = trim($data['login'] ?? '');
$email = trim($data['email'] ?? '');
$pass  = $data['pass'] ?? '';
$pass2 = $data['pass2'] ?? '';

$errors = [];

if (strlen($login) < 3) $errors['login'] = 'Минимум 3 символа';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Некорректный email';
if (strlen($pass) < 6) $errors['pass'] = 'Минимум 6 символов';
if ($pass !== $pass2) $errors['pass2'] = 'Пароли не совпадают';

if ($errors) {
    jsonResponse(['errors' => $errors], 422);
}

$pdo = getDB();

// Проверка уникальности
$stmt = $pdo->prepare("SELECT id FROM users WHERE login = ? OR email = ?");
$stmt->execute([$login, $email]);
if ($stmt->fetch()) {
    jsonResponse(['error' => 'Логин или email уже занят'], 409);
}

$hash = password_hash($pass, PASSWORD_DEFAULT);
$pdo->prepare("INSERT INTO users (login, email, password) VALUES (?, ?, ?)")
    ->execute([$login, $email, $hash]);

$userId = $pdo->lastInsertId();

$_SESSION['user_id']    = $userId;
$_SESSION['user_name']  = $login;
$_SESSION['user_email'] = $email;
$_SESSION['user_role']  = 'user';

jsonResponse([
    'ok'   => true,
    'user' => ['id' => $userId, 'login' => $login, 'email' => $email]
], 201);