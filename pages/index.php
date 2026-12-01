<?php
require_once __DIR__ . '/../functions/database.php';
$pdo = getDB();

// ДОБАВЛЕНО: u.avatar AS author_avatar
$videos = $pdo->query(
    "SELECT v.id, v.title, v.filename, v.preview, v.views, v.created_at, 
            u.login AS author, u.avatar AS author_avatar
     FROM videos v
     JOIN users u ON u.id = v.user_id
     WHERE v.status IN ('none', 'violation')
     ORDER BY v.created_at DESC
     LIMIT 20"
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ВидеоХостинг</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<?php require_once __DIR__ . '/../includes/header.php'; ?>

<section class="hero-banner">
    <div class="hero-bg" style="background-image: url('https://i.pinimg.com/736x/05/e3/ea/05e3ea8567d4a2a786673adbc319a231.jpg');"></div>
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h2 class="hero-title">Добро пожаловать на VideoLA</h2>
        <p class="hero-subtitle"> С нашим сервисом вы легко сможете смотреть, загружать и так же оставлять своё мнение к каждому видео</p>
        <a href="upload.php" class="hero-btn">Загрузить видео</a>
    </div>
</section>

<section class="slider-section">
     <h1 class="hero-title2">Галерея интересных моментов</h1>
    <div class="carousel">
        <button class="carousel-btn prev" id="slider-prev">‹</button>

        <div class="carousel-viewport">
            <div class="carousel-track" id="slider-track">
                <div class="carousel-item">
                    <img src="../assets/img/1.jpg" alt="slide">
                </div>
                <div class="carousel-item">
                    <img src="../assets/img/2.jpg" alt="slide">
                </div>
                <div class="carousel-item">
                    <img src="../assets/img/6.jpg" alt="slide">
                </div>
               <div class="carousel-item">
                    <img src="../assets/img/palm-bg.jpg" alt="slide">
                </div>
                <div class="carousel-item">
                    <img src="../assets/img/7.jpg" alt="slide">
                </div>
            </div>
        </div>

        <button class="carousel-btn next" id="slider-next">›</button>
    </div>

    <div class="carousel-dots" id="slider-dots"></div>
</section>

<main class="main">
    <h1 class="ttl">Последние видео</h1>
    <div class="vid-list">
        <?php if (!$videos): ?>
            <p class="empty">Пока нет видео</p>
        <?php else: ?>
            <?php foreach ($videos as $v): ?>
                <a href="video.php?id=<?= (int)$v['id'] ?>" class="vid-card">
                    <div class="vid-thumb-wrap">
                        <!-- ВЫВОД ОБЛОЖКИ -->
                        <?php if (!empty($v['preview'])): ?>
                            <img src="../uploads/previews/<?= htmlspecialchars($v['preview']) ?>" alt="Обложка">
                        <?php else: ?>
                            <div class="vid-thumb no-img">
                                <span>▶</span>
                            </div>
                        <?php endif; ?>
                        <span class="vid-duration">0:00</span>
                    </div>
                    <div class="vid-info">
                        <!-- ВЫВОД АВАТАРКИ АВТОРА -->
                        <div class="vid-avatar">
                            <?php if (!empty($v['author_avatar']) && $v['author_avatar'] !== 'default.jpg'): ?>
                                <img src="../uploads/avatars/<?= htmlspecialchars($v['author_avatar']) ?>" alt="Аватар">
                            <?php else: ?>
                                <span><?= mb_substr($v['author'], 0, 1) ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="vid-meta-text">
                            <h3 class="vid-title"><?= htmlspecialchars($v['title']) ?></h3>
                            <p class="vid-author"><?= htmlspecialchars($v['author']) ?></p>
                            <p class="vid-stats"><?= (int)$v['views'] ?> просмотров</p>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</main>

<script src="../assets/js/main.js"></script>
<script src="../assets/js/header.js"></script>
</body>
</html>