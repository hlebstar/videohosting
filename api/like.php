<?php
session_start();
require_once __DIR__ . '/../functions/database.php';
require_once __DIR__ . '/../functions/helpers.php';

if (empty($_SESSION['user_id'] ?? null)) {
    jsonResponse(['error' => 'Войдите'], 401);
}

$data = json_decode(file_get_contents('php://input'), true) ?? [];
$videoId = (int)($data['video_id'] ?? 0);
$type = $data['type'] ?? ''; // like | dislike

if ($videoId < 1 || !in_array($type, ['like', 'dislike'], true)) {
    jsonResponse(['error' => 'Неверные данные'], 422);
}

$pdo = getDB();
$userId = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT type FROM video_likes WHERE user_id = ? AND video_id = ?");
$stmt->execute([$userId, $videoId]);
$exist = $stmt->fetch();

if ($exist) {
    jsonResponse(['error' => 'Вы уже голосовали'], 409);
}

$pdo->prepare("INSERT INTO video_likes (user_id, video_id, type) VALUES (?, ?, ?)")
    ->execute([$userId, $videoId, $type]);

$field = $type === 'like' ? 'likes' : 'dislikes';
$pdo->prepare("UPDATE videos SET {$field} = {$field} + 1 WHERE id = ?")->execute([$videoId]);

$stmt = $pdo->prepare("SELECT likes, dislikes FROM videos WHERE id = ?");
$stmt->execute([$videoId]);
$row = $stmt->fetch();

jsonResponse(['ok' => true, 'likes' => (int)$row['likes'], 'dislikes' => (int)$row['dislikes']]);