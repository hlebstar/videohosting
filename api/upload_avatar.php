<?php
session_start();
require_once __DIR__ . '/../functions/database.php';

if (empty($_SESSION['user_id'])) {
    echo json_encode(['ok' => false, 'error' => 'Вы не авторизованы']);
    exit;
}

if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['avatar'];
    
    if ($file['size'] > 2 * 1024 * 1024) {
        echo json_encode(['ok' => false, 'error' => 'Файл больше 2 МБ']);
        exit;
    }
    
    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
    if (!in_array($file['type'], $allowedTypes)) {
        echo json_encode(['ok' => false, 'error' => 'Разрешены только JPG, PNG']);
        exit;
    }

    //создание папки
    $uploadDir = __DIR__ . '/../uploads/avatars/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $newName = uniqid('avatar_') . '.' . $ext;
    $destination = $uploadDir . $newName;

    if (move_uploaded_file($file['tmp_name'], $destination)) {
        $pdo = getDB();
        
        $stmt = $pdo->prepare("SELECT avatar FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $oldAvatar = $stmt->fetchColumn();
        
        if ($oldAvatar && $oldAvatar !== 'default.jpg' && file_exists($uploadDir . $oldAvatar)) {
            unlink($uploadDir . $oldAvatar);
        }

        $update = $pdo->prepare("UPDATE users SET avatar = ? WHERE id = ?");
        $update->execute([$newName, $_SESSION['user_id']]);

        echo json_encode(['ok' => true, 'avatar' => $newName]);
    } else {
        echo json_encode(['ok' => false, 'error' => 'Ошибка сохранения на диск']);
    }
} else {
    echo json_encode(['ok' => false, 'error' => 'Файл не выбран']);
}