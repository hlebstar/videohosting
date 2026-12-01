<?php
session_start();
require_once __DIR__ . '/../functions/database.php';

$id = (int)($_GET['id'] ?? 0);
if ($id < 1) {
    header('Location: index.php');
    exit;
}

$pdo = getDB();

// ДОБАВЛЕНО: u.avatar AS author_avatar
$stmt = $pdo->prepare(
    "SELECT v.*, u.login AS author, u.avatar AS author_avatar, c.name AS category
     FROM videos v
     JOIN users u ON u.id = v.user_id
     LEFT JOIN categories c ON c.id = v.category_id
     WHERE v.id = ?"
);
$stmt->execute([$id]);
$video = $stmt->fetch();

if (!$video) {
    echo 'Видео не найдено';
    exit;
}

$pdo->prepare("UPDATE videos SET views = views + 1 WHERE id = ?")->execute([$id]);

$stmt = $pdo->prepare(
    "SELECT cm.text, cm.created_at, u.login
     FROM comments cm
     JOIN users u ON u.id = cm.user_id
     WHERE cm.video_id = ?
     ORDER BY cm.created_at ASC"
);
$stmt->execute([$id]);
$comments = $stmt->fetchAll();

$src = '../uploads/videos/' . htmlspecialchars($video['filename']);
$isAuth = !empty($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($video['title']) ?> — VideoLA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<?php require_once __DIR__ . '/../includes/header.php'; ?>

<main class="main">
    <div class="watch-layout">
        <div class="watch-main">
            <div class="player">
                <video controls class="player-vid" src="<?= $src ?>">
                    Ваш браузер не поддерживает видео.
                </video>
            </div>

            <div class="vid-head">
                <h1 class="vid-name"><?= htmlspecialchars($video['title']) ?></h1>

                <div class="streamer-info">
                    <!-- ВЫВОД АВАТАРКИ АВТОРА -->
                    <div class="avatar">
                        <?php if (!empty($video['author_avatar']) && $video['author_avatar'] !== 'default.jpg'): ?>
                            <img src="../uploads/avatars/<?= htmlspecialchars($video['author_avatar']) ?>" alt="Аватар" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                        <?php else: ?>
                            <span style="display: flex; width: 100%; height: 100%; align-items: center; justify-content: center; font-weight: bold; color: #6f0875; background: #f0f0f0; border-radius: 50%;">
                                <?= mb_substr($video['author'], 0, 1) ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="streamer-meta">
                        <div class="streamer-name"><?= htmlspecialchars($video['author']) ?></div>
                        <div class="streamer-cat"><?= htmlspecialchars($video['category'] ?? 'Без категории') ?></div>
                    </div>
                </div>

                <div class="vid-stats-bar">
                    <div class="stats-left">
                        <span id="likes"><?= (int)$video['likes'] ?></span> лайков ·
                        <span id="dislikes"><?= (int)$video['dislikes'] ?></span> дизлайков ·
                        <?= (int)$video['views'] + 1 ?> просмотров
                    </div>
                    <div class="vid-actions">
                        <button class="btn-act" id="btn-like" type="button">Лайк</button>
                        <button class="btn-act" id="btn-dislike" type="button">Дизлайк</button>
                    </div>
                </div>
            </div>

            <div class="vid-desc-box">
                <h3 class="ttl-sm">Описание</h3>
                <p class="vid-desc"><?= nl2br(htmlspecialchars($video['description'] ?: 'Без описания')) ?></p>
            </div>
        </div>

       <div class="watch-side">
    <div class="chat-header">
        <h2>Комментарии</h2>
    </div>

    <div class="chat-list" id="com-list">
        <?php foreach ($comments as $cm): ?>
            <div class="chat-msg">
                <span class="chat-user"><?= htmlspecialchars($cm['login']) ?></span>
                <span class="chat-text"><?= htmlspecialchars($cm['text']) ?></span>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="chat-input-area">
        <?php if (!empty($_SESSION['user_id'])): ?>
            <form id="com-form" class="chat-form">
                <input type="hidden" id="video-id" value="<?= (int)$video['id'] ?>">
                <input type="hidden" id="user-id" value="<?= (int)$_SESSION['user_id'] ?>">
                <input type="text" id="com-text" class="chat-input"
                       placeholder="Написать комментарий..." autocomplete="off">
                <button type="submit" class="chat-send-btn">▶</button>
            </form>
            <span class="f-err" id="err-com"></span>
        <?php else: ?>
            <p style="font-size:13px;color:#888;padding:8px;">
                <a href="login.php">Войдите</a>, чтобы комментировать
            </p>
        <?php endif; ?>
    </div>
</div>
    </div>
</main>

<script src="../assets/js/video.js"></script>
<script src="../assets/js/header.js"></script>
</body>
</html>