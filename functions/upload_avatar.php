<?php
session_start();
require_once __DIR__ . '/database.php';

require_once __DIR__ . '/../vendor/autoload.php';

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

if (empty($_SESSION['user_id'])) {
    echo json_encode(['ok' => false, 'error' => 'Вы не авторизованы']);
    exit;
}

if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['avatar'];
    
    $uploadDir = __DIR__ . '/../uploads/avatars/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $newName = uniqid('avatar_') . '.jpg';
    $destination = $uploadDir . $newName;

    try {
        $manager = new ImageManager(Driver::class);
        $image = $manager->decode($file['tmp_name']);
        $image->cover(200, 200);
        $image->save($destination, quality: 80);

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
        
    } catch (Exception $e) {
        echo json_encode(['ok' => false, 'error' => 'Ошибка обработки фото: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['ok' => false, 'error' => 'Файл не выбран']);
}