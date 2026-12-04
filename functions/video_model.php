<?php
require_once __DIR__ . '/database.php';

function getLatestVideos(int $limit = 20): array {
    $pdo = getDB();
    $stmt = $pdo->prepare(
        "SELECT v.id, v.title, v.filename, v.preview, v.views, v.created_at, 
                u.login AS author, u.avatar AS author_avatar
         FROM videos v
         JOIN users u ON u.id = v.user_id
         WHERE v.status IN ('none', 'violation')
         ORDER BY v.created_at DESC
         LIMIT ?"
    );
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

function getVideoById(int $id): ?array {
    $pdo = getDB();
    $stmt = $pdo->prepare(
        "SELECT v.*, u.login AS author, u.avatar AS author_avatar, c.name AS category
         FROM videos v
         JOIN users u ON u.id = v.user_id
         LEFT JOIN categories c ON c.id = v.category_id
         WHERE v.id = ?"
    );
    $stmt->execute([$id]);
    $video = $stmt->fetch();
    return $video ?: null;
}

function getCommentsByVideoId(int $id): array {
    $pdo = getDB();
    $stmt = $pdo->prepare(
        "SELECT cm.text, cm.created_at, u.login
         FROM comments cm
         JOIN users u ON u.id = cm.user_id
         WHERE cm.video_id = ?
         ORDER BY cm.created_at ASC"
    );
    $stmt->execute([$id]);
    return $stmt->fetchAll();
}

function incrementVideoViews(int $id): void {
    $pdo = getDB();
    $pdo->prepare("UPDATE videos SET views = views + 1 WHERE id = ?")->execute([$id]);
}

function getUserVideos(int $userId): array {
    $pdo = getDB();
    $stmt = $pdo->prepare(
        "SELECT v.id, v.title, v.description, v.filename, v.preview, v.status, v.views, v.created_at,
                (SELECT COUNT(*) FROM comments c WHERE c.video_id = v.id) AS comments_count
         FROM videos v
         WHERE v.user_id = ?
         ORDER BY v.created_at DESC"
    );
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

function handleVideoUpload(int $userId, array $post, array $files): array {
    $title = trim($post['title'] ?? '');
    $desc = trim($post['desc'] ?? '');
    $cat = !empty($post['cat']) ? (int)$post['cat'] : null;

    if (mb_strlen($title) < 3) {
        return ['error' => 'Название должно быть минимум 3 символа'];
    }

    $fileName = null;
    $previewName = null;

    if (isset($files['video']) && $files['video']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../uploads/videos/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $ext = strtolower(pathinfo($files['video']['name'], PATHINFO_EXTENSION));
        if ($ext === 'mp4') {
            $fileName = time() . '_' . basename($files['video']['name']);
            $videoPath = $uploadDir . $fileName;
            move_uploaded_file($files['video']['tmp_name'], $videoPath);

            $previewDir = __DIR__ . '/../uploads/previews/';
            if (!is_dir($previewDir)) mkdir($previewDir, 0777, true);
            
            $previewName = time() . '_preview.jpg';
            $previewPath = $previewDir . $previewName;
            
            $ffmpegPath = __DIR__ . '/../ffmpeg.exe'; 
            $cmd = "$ffmpegPath -i \"$videoPath\" -ss 00:00:01 -vframes 1 -vf \"scale=640:-1\" \"$previewPath\" 2>&1";
            exec($cmd);
        } else {
            return ['error' => 'Видео должно быть в формате .mp4'];
        }
    } else {
        return ['error' => 'Выберите видеофайл'];
    }

    if ($fileName) {
        $pdo = getDB();
        $stmt = $pdo->prepare("INSERT INTO videos (user_id, title, description, category_id, filename, preview) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$userId, $title, $desc, $cat, $fileName, $previewName]);
        return ['success' => true];
    }

    return ['error' => 'Неизвестная ошибка'];
}

