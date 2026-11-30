<?php
session_start();
require_once __DIR__ . '/../functions/database.php';

if (empty($_SESSION['user_id'] ?? null)) {
    header('Location: login.php');
    exit;
}

$pdo = getDB();
$stmt = $pdo->prepare(
    "SELECT id, title, description, filename, status, views, created_at
     FROM videos
     WHERE user_id = ?
     ORDER BY created_at DESC"
);
$stmt->execute([$_SESSION['user_id']]);
$myVideos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>мои видео</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header class="hd">
    <div class="hd-in">
        <a href="index.php" class="logo">
            <span class="logo-icon"></span> VideoLA
        </a>

        <form class="srch" action="index.php" method="get">
            <input type="text" name="q" placeholder="Поиск видео..." class="srch-in">
            <button type="submit" class="srch-btn">Найти</button>
        </form>

        <nav class="nav">
            <a href="upload.php" class="nav-l">Загрузить</a>
        </nav>

        <div class="hd-actions">
            <div class="user-menu">
                <button class="user-avatar-btn" id="user-menu-btn">
                    <div class="avatar-mini"></div>
                </button>
                <div class="user-dropdown" id="user-dropdown">
                    <div class="dropdown-header">
                        <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong>
                        <span><?= htmlspecialchars($_SESSION['user_email']) ?></span>
                    </div>
                    <a href="my-videos.php" class="dropdown-item">Мои видео</a>
                    <hr class="dropdown-divider">
                    <a href="logout.php" class="dropdown-item text-danger">Выйти</a>
                </div>
            </div>
        </div>
    </div>
</header>

<main class="main" style="max-width: 1200px; padding: 0 20px;">
       <div class="channel-header">
        <div class="channel-avatar-wrap">
            <div class="channel-avatar" id="avatar-preview"></div>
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
                <div class="vid-thumb no-img"><span>▶</span></div>
                <span class="vid-duration">0:00</span>
            </div>
            <div class="vid-info">
                <div class="vid-avatar"></div>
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
                    <th>Дата </th>
                    <th>Просмотры</th>
                    <th>Комментарии</th>
                </tr>
            </thead>
          

<tbody id="video-table-body">
<?php if (empty($myVideos)): ?>
    <tr>
        <td colspan="7">У вас пока нет загруженных видео</td>
    </tr>
<?php else: ?>
    <?php foreach ($myVideos as $v): ?>
        <tr>
            <td><input type="checkbox"></td>
            <td>
                <div class="table-vid-item">
                    <a href="video.php?id=<?= (int)$v['id'] ?>" class="table-thumb">
                        <span class="table-dur">0:00</span>
                    </a>
                    <div class="table-vid-info">
                        <div class="table-vid-title">
                            <a href="video.php?id=<?= (int)$v['id'] ?>">
                                <?= htmlspecialchars($v['title']) ?>
                            </a>
                        </div>
                        <div class="table-vid-desc">
                            <?= htmlspecialchars(mb_strimwidth($v['description'] ?? '', 0, 80, '...')) ?>
                        </div>
                    </div>
                </div>
            </td>
            <td><span style="color:#666;">—</span></td>
            <td><span style="color:#666;"><?= htmlspecialchars($v['status']) ?></span></td>
            <td>
                <div style="color:#222;"><?= date('d.m.Y', strtotime($v['created_at'])) ?></div>
                <div style="font-size:12px; color:#888;">Загружено</div>
            </td>
            <td><?= (int)$v['views'] ?></td>
            <td>0</td>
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