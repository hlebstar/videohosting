<?php
require_once __DIR__ . '/database.php';

function getAllVideosForAdmin(): array {
    $pdo = getDB();
    return $pdo->query(
        "SELECT v.id, v.title, v.status, u.login AS author 
         FROM videos v 
         JOIN users u ON u.id = v.user_id 
         ORDER BY v.created_at DESC"
    )->fetchAll();
}

function getAllUsers(): array {
    $pdo = getDB();
    return $pdo->query("SELECT id, login, email, role FROM users")->fetchAll();
}

function getAllCategories(): array {
    $pdo = getDB();
    return $pdo->query("SELECT id, name FROM categories")->fetchAll();
}

function updateVideoStatus(int $videoId, string $status): bool {
    $pdo = getDB();
    $stmt = $pdo->prepare("UPDATE videos SET status = ? WHERE id = ?");
    return $stmt->execute([$status, $videoId]);
}