<?php
session_start();
require_once __DIR__ . '/../functions/database.php';

$data = json_decode(file_get_contents('php://input'), true);
$video_id = (int)($data['video_id'] ?? 0);
$status = $data['status'] ?? '';

if (!in_array($status, ['none', 'violation', 'shadow', 'ban'])) {
    echo json_encode(['ok' => false, 'error' => 'Неверный статус']);
    exit;
}

$pdo = getDB();
$stmt = $pdo->prepare("UPDATE videos SET status = ? WHERE id = ?");
$stmt->execute([$status, $video_id]);

echo json_encode(['ok' => true]);