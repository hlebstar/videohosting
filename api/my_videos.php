<?php

session_start();

require_once __DIR__ . '/../functions/database.php';
require_once __DIR__ . '/../functions/helpers.php';

if (empty($_SESSION['user_id'] ?? null)) {
    jsonResponse(['error' => 'войдите в акаунт'], 401);
}

$pdo = getDB();
$stmt = $pdo -> prepare(

"SELECT id, title, description, filename, status, likes, views, created_at
FROM videos 
WHERE user_id = ?
ORDER BY created_at DESC"

);

$stmt -> execute([$_SESSION['user_id']]);
$videos = $stmt ->fetchAll();

jsonResponse(['ok' => true, 'items' => $videos]);
