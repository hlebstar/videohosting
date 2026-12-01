<?php
session_start();
require_once __DIR__ . '/../functions/database.php';

if (empty($_SESSION['user_id'] ?? null)) {
    header('Location: login.php');
    exit;
}

$pdo = getDB();
$stmtAvatar = $pdo->prepare("SELECT avatar FROM users WHERE id = ?");
$stmtAvatar->execute([$_SESSION['user_id']]);
$currentAvatar = $stmtAvatar->fetchColumn();
$stmt = $pdo->prepare(
    "SELECT v.id, v.title, v.description, v.filename, v.preview, v.status, v.views, v.created_at,
            (SELECT COUNT(*) FROM comments c WHERE c.video_id = v.id) AS comments_count
     FROM videos v
     WHERE v.user_id = ?
     ORDER BY v.created_at DESC"
);
$stmt->execute([$_SESSION['user_id']]);
$myVideos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мои видео — VideoLA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<?php require_once __DIR__ . '/../includes/header.php'; ?>

<main class="main" style="max-width: 1200px; padding: 0 20px;">
    <div class="channel-header">
        <div class="channel-avatar-wrap">
            <div class="channel-avatar" id="avatar-preview">
                <?php if ($currentAvatar && $currentAvatar !== 'default.jpg'): ?>
                    <img src="../uploads/avatars/<?= htmlspecialchars($currentAvatar) ?>" alt="Аватар">
                <?php else: ?>
                    <span><?= mb_substr($_SESSION['user_name'], 0, 1) ?></span>
                <?php endif; ?>
            </div>
            
            <input type="hidden" id="user-id" value="<?= (int)$_SESSION['user_id'] ?>">
            
            <input type="file" id="avatar-input" accept="image/jpeg, image/png" style="display: none;">
            <button class="btn-edit-avatar" id="btn-edit-avatar" title="Изменить фото">ред</button>
        </div>
        
        <div class="channel-info">
            <h1 class="channel-name"><?= htmlspecialchars($_SESSION['user_name']) ?></h1>
            <p class="channel-handle">@<?= htmlspecialchars($_SESSION['user_name']) ?>-<?= $_SESSION['user_id'] ?> · <a href="#" style="color:#606060; text-decoration:none;">Перейти на канал</a></p>
        </div>
    </div>

    <div class="section-header">
        <h2 class="section-title">История</h2>
        <a href="#" class="view-all-link">Посмотреть все</a>
    </div>

    <div class="history-grid">
    <?php if (empty($myVideos)): ?>
        <p class="empty">Пока нет видео</p>
    <?php else: ?>
        <?php foreach ($myVideos as $v): ?>
            <a href="video.php?id=<?= (int)$v['id'] ?>" class="vid-card">
                <div class="vid-thumb-wrap">
                    <?php if (!empty($v['preview'])): ?>
                        <img src="../uploads/previews/<?= htmlspecialchars($v['preview']) ?>" alt="Обложка">
                    <?php else: ?>
                        <video class="vid-thumb-video" src="../uploads/videos/<?= htmlspecialchars($v['filename']) ?>#t=0.1" preload="metadata" muted></video>
                    <?php endif; ?>
                    <span class="vid-duration">0:00</span>
                </div>
                <div class="vid-info">
                    <div class="vid-avatar">
                        <?php if ($currentAvatar && $currentAvatar !== 'default.jpg'): ?>
                            <img src="../uploads/avatars/<?= htmlspecialchars($currentAvatar) ?>" alt="Аватар">
                        <?php else: ?>
                            <span><?= mb_substr($_SESSION['user_name'], 0, 1) ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="vid-meta-text">
                        <h3 class="vid-title"><?= htmlspecialchars($v['title']) ?></h3>
                        <p class="vid-author"><?= htmlspecialchars($_SESSION['user_name']) ?></p>
                        <p class="vid-stats"><?= (int)$v['views'] ?> просмотров · <?= date('d.m.Y', strtotime($v['created_at'])) ?></p>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    <?php endif; ?>
    </div>

    <div class="studio-table-section">
        <div class="studio-table-header">
            <div class="filter-box">
                <input type="text" id="video-search" placeholder="Фильтр по названию..." class="filter-input">
            </div>
        </div>

        <table class="studio-table">
            <thead>
                <tr>
                    <th style="width: 40px;"><input type="checkbox"></th>
                    <th>Видео</th>
                    <th>Уведомления</th>
                    <th>Доступ</th>
                    <th>Дата</th>
                    <th>Просмотры</th>
                    <th>Комментарии</th>
                </tr>
            </thead>
            <tbody id="video-table-body">
            <?php if (empty($myVideos)): ?>
                <tr><td colspan="7">У вас пока нет загруженных видео</td></tr>
            <?php else: ?>
                <?php foreach ($myVideos as $v): ?>
                    <tr>
                        <td><input type="checkbox"></td>
                        <td>
                            <div class="table-vid-item">
                                <a href="video.php?id=<?= (int)$v['id'] ?>" class="table-thumb">
                                    <?php if (!empty($v['preview'])): ?>
                                        <img src="../uploads/previews/<?= htmlspecialchars($v['preview']) ?>" alt="Обложка">
                                    <?php else: ?>
                                        <video class="table-thumb-video" src="../uploads/videos/<?= htmlspecialchars($v['filename']) ?>#t=0.1" preload="metadata" muted></video>
                                    <?php endif; ?>
                                </a>
                                <div class="table-vid-info">
                                    <div class="table-vid-title">
                                        <a href="video.php?id=<?= (int)$v['id'] ?>"><?= htmlspecialchars($v['title']) ?></a>
                                    </div>
                                    <div class="table-vid-desc"><?= htmlspecialchars(mb_strimwidth($v['description'] ?? '', 0, 80, '...')) ?></div>
                                </div>
                            </div>
                        </td>

                        <td>
                            <?php if ($v['status'] === 'none'): ?>
                                <span style="color:#27ae60;">Все ок</span>
                            <?php elseif ($v['status'] === 'violation'): ?>
                                <span style="color:#e74c3c;">Жалоба</span>
                            <?php else: ?>
                                <span style="color:#e74c3c;">Блок</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span style="color:#666;">
                                <?php 
                                    if ($v['status'] === 'none') echo 'Открыто';
                                    elseif ($v['status'] === 'violation') echo 'Нарушение';
                                    elseif ($v['status'] === 'shadow') echo 'Теневой бан';
                                    else echo 'Бан';
                                ?>
                            </span>
                        </td>

                        <td>
                            <div style="color:#222;"><?= date('d.m.Y', strtotime($v['created_at'])) ?></div>
                            <div style="font-size:12px; color:#888;">Загружено</div>
                        </td>
                        <td><?= (int)$v['views'] ?></td>
                        <td><?= (int)$v['comments_count'] ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<script src="../assets/js/my-videos.js"></script>
<script src="../assets/js/header.js"></script>
</body>
</html>