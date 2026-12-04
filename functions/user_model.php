<?php
require_once __DIR__ . '/database.php';

function getUserAvatar(int $userId): ?string {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT avatar FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    return $stmt->fetchColumn();
}

function updateUserAvatar(int $userId, string $avatarName): void {
    $pdo = getDB();
    $stmt = $pdo->prepare("UPDATE users SET avatar = ? WHERE id = ?");
    $stmt->execute([$avatarName, $userId]);
}